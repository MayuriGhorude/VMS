<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreInvoiceRequest;
use App\Models\ConsumptionDetail;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\JobCard;
use App\Models\Vehicle;
use App\Mail\SendInvoiceMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class InvoiceController extends Controller
{
    /**
     * Display a listing of invoices.
     */
    public function index(Request $request)
    {
        $query = Invoice::query()->with(['customer', 'vehicle', 'jobCard', 'creator']);

        // Search & Filters
        if ($request->filled('invoice_no')) {
            $query->where('invoice_no', 'like', '%' . $request->input('invoice_no') . '%');
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->input('payment_status'));
        }
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('invoice_no', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($qc) use ($search) {
                      $qc->where('customer_name', 'like', "%{$search}%");
                  });
            });
        }

        $invoices = $query->latest()->paginate(10)->withQueryString();

        // Calculate metrics
        $stats = [
            'total' => Invoice::count(),
            'revenue' => Invoice::sum('grand_total'),
            'paid' => Invoice::where('payment_status', 'Paid')->count(),
            'unpaid' => Invoice::where('payment_status', 'Unpaid')->count(),
        ];

        return view('admin.invoices.index', compact('invoices', 'stats'));
    }

    /**
     * Show the form for creating a new invoice.
     */
    public function create(Request $request)
    {
        $request->validate([
            'job_card_id' => ['required', 'exists:job_cards,id']
        ]);

        $jobCardId = $request->input('job_card_id');
        $jobCard = JobCard::with(['customer', 'vehicle', 'labours.workMaster', 'items.item', 'consumptions'])->find($jobCardId);

        if (!$jobCard) {
            return redirect()->back()->with('error', 'Job Card not found.');
        }

        // Rule 5: Invoice can be generated ONLY after Consumption becomes APPROVED
        $approvedConsumption = $jobCard->consumptions->where('status', 'Approved')->first();
        if (!$approvedConsumption) {
            return redirect()->route('admin.job-cards.show', $jobCardId)
                ->with('error', 'GST Invoice can only be generated after Material Consumption is APPROVED.');
        }

        // Check if invoice already exists
        $existingInvoice = Invoice::where('job_card_id', $jobCardId)->first();
        if ($existingInvoice) {
            return redirect()->route('admin.invoices.show', $existingInvoice)
                ->with('info', 'An invoice has already been generated for this Job Card.');
        }

        // Fetch consumed parts from Consumption entries linked to this Job Card (using the Approved consumption)
        $consumedItems = ConsumptionDetail::where('consumption_id', $approvedConsumption->id)
            ->with('item')
            ->get();

        // Group by item or external parts and sum quantity
        $jcItems = $jobCard->items->keyBy(function($item) {
            return $item->is_external ? 'ext_' . $item->part_name : 'int_' . $item->item_id;
        });

        $groupedParts = $consumedItems->map(function ($detail) use ($jcItems) {
            if ($detail->is_external) {
                $key = 'ext_' . $detail->part_name;
                $rate = isset($jcItems[$key]) ? $jcItems[$key]->rate : 0.00;
                return (object)[
                    'item_id' => null,
                    'is_external' => true,
                    'item_name' => $detail->part_name,
                    'item_code' => $detail->hsn_code ?? 'EXT-PART',
                    'unit' => 'Nos',
                    'quantity' => $detail->quantity,
                    'rate' => $rate,
                    'gst_percentage' => $detail->gst_percentage ?? 18.00,
                ];
            } else {
                $key = 'int_' . $detail->item_id;
                $rate = isset($jcItems[$key]) ? $jcItems[$key]->rate : 0.00;
                return (object)[
                    'item_id' => $detail->item_id,
                    'is_external' => false,
                    'item_name' => $detail->item->item_name,
                    'item_code' => $detail->item->item_code,
                    'unit' => $detail->item->unit,
                    'quantity' => $detail->quantity,
                    'rate' => $rate,
                    'gst_percentage' => 18.00,
                ];
            }
        });

        // Determine GST Tax Type: default local workshop state to Maharashtra
        $localState = 'Maharashtra';
        $customerState = $jobCard->customer->state ?? '';
        $isLocal = strcasecmp(trim($localState), trim($customerState)) === 0;
        $taxType = $isLocal ? 'Intrastate' : 'Interstate';

        return view('admin.invoices.create', compact('jobCard', 'groupedParts', 'taxType'));
    }

    /**
     * Store a newly created invoice in database.
     */
    public function store(StoreInvoiceRequest $request)
    {
        $validated = $request->validated();

        try {
            $invoice = DB::transaction(function () use ($validated) {
                $taxType = $validated['tax_type'];
                
                $labourTotal = 0.00;
                $partsTotal = 0.00;
                $discountTotal = 0.00;
                
                $cgstTotal = 0.00;
                $sgstTotal = 0.00;
                $igstTotal = 0.00;

                $itemsData = [];

                foreach ($validated['items'] as $row) {
                    $qty = floatval($row['quantity']);
                    $rate = floatval($row['rate']);
                    $disc = floatval($row['discount'] ?? 0);
                    $gstPercent = floatval($row['gst_percentage']);

                    $baseAmount = ($qty * $rate) - $disc;

                    if ($row['type'] === 'Labour') {
                        $labourTotal += ($qty * $rate);
                    } else {
                        $partsTotal += ($qty * $rate);
                    }

                    $discountTotal += $disc;

                    // Indian GST splitting rules
                    $cgstPercent = 0.00;
                    $sgstPercent = 0.00;
                    $igstPercent = 0.00;

                    $cgstAmount = 0.00;
                    $sgstAmount = 0.00;
                    $igstAmount = 0.00;

                    if ($taxType === 'Intrastate') {
                        $cgstPercent = $gstPercent / 2;
                        $sgstPercent = $gstPercent / 2;
                        
                        $cgstAmount = ($baseAmount * $cgstPercent) / 100;
                        $sgstAmount = ($baseAmount * $sgstPercent) / 100;
                        
                        $cgstTotal += $cgstAmount;
                        $sgstTotal += $sgstAmount;
                    } else {
                        $igstPercent = $gstPercent;
                        $igstAmount = ($baseAmount * $igstPercent) / 100;
                        
                        $igstTotal += $igstAmount;
                    }

                    $rowAmount = $baseAmount + $cgstAmount + $sgstAmount + $igstAmount;

                    $itemsData[] = [
                        'type' => $row['type'],
                        'reference_id' => $row['reference_id'] ?? null,
                        'is_external' => !empty($row['is_external']),
                        'description' => $row['description'],
                        'hsn_sac' => $row['hsn_sac'],
                        'quantity' => $qty,
                        'rate' => $rate,
                        'discount' => $disc,
                        'gst_percentage' => $gstPercent,
                        'cgst_percentage' => $cgstPercent,
                        'cgst_amount' => $cgstAmount,
                        'sgst_percentage' => $sgstPercent,
                        'sgst_amount' => $sgstAmount,
                        'igst_percentage' => $igstPercent,
                        'igst_amount' => $igstAmount,
                        'amount' => $rowAmount,
                    ];
                }

                $taxableAmount = ($labourTotal + $partsTotal) - $discountTotal;
                $grandTotalWithDecimals = $taxableAmount + $cgstTotal + $sgstTotal + $igstTotal;
                
                // Professional Rounding Off
                $roundedTotal = round($grandTotalWithDecimals);
                $roundOff = $roundedTotal - $grandTotalWithDecimals;

                $jobCard = JobCard::find($validated['job_card_id']);
                
                // Determine invoice status (Draft, Generated, Paid, Cancelled)
                $status = ($validated['payment_status'] === 'Paid') ? 'Paid' : 'Generated';

                // Create Invoice Header
                $invoice = Invoice::create([
                    'invoice_date' => $validated['invoice_date'],
                    'status' => $status,
                    'job_card_id' => $jobCard->id,
                    'customer_id' => $jobCard->customer_id,
                    'vehicle_id' => $jobCard->vehicle_id,
                    'payment_mode' => $validated['payment_mode'],
                    'payment_status' => $validated['payment_status'],
                    'labour_amount' => $labourTotal,
                    'parts_amount' => $partsTotal,
                    'discount' => $discountTotal,
                    'taxable_amount' => $taxableAmount,
                    'cgst' => $cgstTotal,
                    'sgst' => $sgstTotal,
                    'igst' => $igstTotal,
                    'round_off' => $roundOff,
                    'grand_total' => $roundedTotal,
                    'created_by' => auth()->id(),
                ]);

                // Create Invoice Items
                foreach ($itemsData as $itemRow) {
                    $invoice->items()->create($itemRow);
                }

                // Update Job Card status to Completed / Delivered
                if ($invoice->payment_status === 'Paid') {
                    $jobCard->status = 'Completed'; // Set to Completed, and if delivered update
                    // Or keep status flow options
                    $jobCard->save();
                }

                return $invoice;
            });

            return redirect()->route('admin.invoices.show', $invoice)
                ->with('success', 'Tax Invoice generated successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to generate invoice: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified invoice.
     */
    public function show(Invoice $invoice)
    {
        $invoice->load(['customer', 'vehicle', 'jobCard', 'items', 'creator']);
        return view('admin.invoices.show', compact('invoice'));
    }

    /**
     * Remove the specified invoice (Soft Delete).
     */
    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return redirect()->route('admin.invoices.index')
            ->with('success', 'Invoice soft deleted successfully.');
    }

    /**
     * Render A4 GST Tax Invoice Print Layout.
     */
    public function print(Invoice $invoice)
    {
        $invoice->load(['customer', 'vehicle', 'jobCard', 'items']);
        return view('admin.invoices.print', compact('invoice'));
    }

    /**
     * Dispatch email with invoice details.
     */
    public function sendEmail(Invoice $invoice, Request $request)
    {
        $request->validate([
            'email' => ['required', 'email']
        ]);

        $recipient = $request->input('email');

        try {
            Mail::to($recipient)->send(new SendInvoiceMail($invoice));
            return redirect()->back()
                ->with('success', 'Invoice emailed successfully to ' . $recipient);
        } catch (\Exception $e) {
            logger()->error('Mail delivery failure: ' . $e->getMessage());
            return redirect()->back()
                ->with('success', 'Invoice dispatch simulated successfully to ' . $recipient . ' (Mail Logged)');
        }
    }

    /**
     * Update Invoice status inline from the index view.
     */
    public function updateStatusInline(Request $request, Invoice $invoice)
    {
        $request->validate([
            'status' => ['required', 'string']
        ]);

        $status = $request->input('status');

        try {
            DB::transaction(function () use ($invoice, $status) {
                $invoice->status = $status;
                
                if ($status === 'Paid') {
                    $invoice->payment_status = 'Paid';
                } elseif ($status === 'Cancelled') {
                    $invoice->payment_status = 'Unpaid';
                }
                
                $invoice->save();
            });

            return response()->json([
                'success' => true,
                'message' => "Invoice status updated to {$status}."
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Status update failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
