<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Invoice: {{ $invoice->invoice_no }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffffff;
            color: #000000;
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            padding: 20px;
        }
        .invoice-border {
            border: 1px solid #000000;
            padding: 15px;
        }
        .header-title {
            font-weight: bold;
            font-size: 18px;
            text-transform: uppercase;
            text-align: center;
            border-bottom: 2px solid #000000;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }
        .meta-table td {
            border: 1px solid #000000;
            padding: 6px;
            vertical-align: top;
        }
        .meta-label {
            font-weight: bold;
            text-transform: uppercase;
            width: 20%;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .data-table th, .data-table td {
            border: 1px solid #000000;
            padding: 5px 6px;
            text-align: left;
            font-size: 10px;
        }
        .data-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
        }
        .total-box {
            border: 1px solid #000000;
            padding: 8px;
            background-color: #f9f9f9;
        }
        .terms {
            font-size: 9px;
            margin-top: 20px;
            border-top: 1px dashed #000000;
            padding-top: 10px;
        }
        @media print {
            body {
                padding: 0;
                margin: 0;
            }
            .d-print-none {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <!-- Print Control Bar -->
    <div class="d-print-none d-flex justify-content-between align-items-center bg-light border p-3 mb-4 rounded">
        <div>
            <h5 class="mb-0 fw-bold">Tax Invoice Print Preview</h5>
            <small class="text-muted">GST Compliant A4 Format.</small>
        </div>
        <div>
            <button onclick="window.print()" class="btn btn-success px-4 rounded-pill">Print Invoice</button>
            <button onclick="window.close()" class="btn btn-outline-secondary px-3 rounded-pill">Close Window</button>
        </div>
    </div>

    <div class="invoice-border">
        <!-- Header -->
        <div class="header-title">TAX INVOICE</div>

        <div class="row g-0 border-bottom border-dark pb-3 mb-3">
            <div class="col-6">
                <h6 class="fw-bold mb-1">VEHICLE MANAGEMENT SYSTEM (VMS)</h6>
                <p class="mb-0">123 ERP Workshop Highway, Mumbai, MH, 400001</p>
                <p class="mb-0">GSTIN: 27AAAAA1111A1Z1 (State: Maharashtra, Code: 27)</p>
                <small>Email: billing@vms-erp.com | Phone: +91 9998887776</small>
            </div>
            <div class="col-6 text-end">
                <h6 class="fw-bold mb-1">Invoice Details</h6>
                <p class="mb-0">Invoice No: <strong>{{ $invoice->invoice_no }}</strong></p>
                <p class="mb-0">Invoice Date: {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('M d, Y') }}</p>
                <p class="mb-0">Job Card No: {{ $invoice->jobCard->job_card_no }}</p>
            </div>
        </div>

        <!-- Customer & Vehicle -->
        <div class="row g-0 border-bottom border-dark pb-3 mb-3">
            <div class="col-6">
                <h6 class="fw-bold mb-1">Billed To (Customer)</h6>
                <p class="mb-0">Name: {{ $invoice->customer->customer_name }}</p>
                <p class="mb-0">Address: {{ $invoice->customer->address }}, {{ $invoice->customer->city }}, {{ $invoice->customer->state }} - {{ $invoice->customer->pincode }}</p>
                <p class="mb-0">GSTIN: {{ $invoice->customer->gst_no ?? 'URP (Unregistered Person)' }}</p>
                <p class="mb-0">Mobile: {{ $invoice->customer->mobile_no }}</p>
            </div>
            <div class="col-6 text-end">
                <h6 class="fw-bold mb-1">Vehicle Description</h6>
                <p class="mb-0">Registration No: <strong>{{ $invoice->vehicle->registration_no }}</strong></p>
                <p class="mb-0">Model: {{ $invoice->vehicle->carCompany->name ?? '' }} {{ $invoice->vehicle->carModel->name ?? '' }}</p>
                <p class="mb-0">Odometer: {{ number_format($invoice->jobCard->odometer_reading) }} KM</p>
            </div>
        </div>

        <!-- Table -->
        <table class="data-table">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 3%;">#</th>
                    <th rowspan="2" style="width: 25%;">Description</th>
                    <th rowspan="2" style="width: 8%;">HSN/SAC</th>
                    <th rowspan="2" style="width: 5%;">Qty</th>
                    <th rowspan="2" style="width: 8%;">Rate</th>
                    <th rowspan="2" style="width: 8%;">Disc</th>
                    <th rowspan="2" style="width: 8%;">Taxable Val.</th>
                    @if($invoice->cgst > 0)
                        <th colspan="2">CGST</th>
                        <th colspan="2">SGST</th>
                    @else
                        <th colspan="2">IGST</th>
                    @endif
                    <th rowspan="2" style="width: 10%;">Total</th>
                </tr>
                <tr>
                    @if($invoice->cgst > 0)
                        <th style="width: 4%;">Rate</th>
                        <th style="width: 8%;">Amt</th>
                        <th style="width: 4%;">Rate</th>
                        <th style="width: 8%;">Amt</th>
                    @else
                        <th style="width: 6%;">Rate</th>
                        <th style="width: 10%;">Amt</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @php $slNo = 1; @endphp
                @foreach($invoice->items as $row)
                    <tr>
                        <td class="text-center">{{ $slNo++ }}</td>
                        <td>
                            {{ $row->description }}
                            @if($row->is_external)
                                <span class="badge bg-secondary text-dark border border-secondary small ms-1" style="font-size: 0.7rem; color: #000 !important; background-color: #f2f2f2 !important;">External Purchase</span>
                            @endif
                        </td>
                        <td class="text-center fw-mono">{{ $row->hsn_sac }}</td>
                        <td class="text-center fw-mono">{{ number_format($row->quantity, 2) }}</td>
                        <td class="text-end fw-mono">{{ number_format($row->rate, 2) }}</td>
                        <td class="text-end fw-mono text-danger">{{ number_format($row->discount, 2) }}</td>
                        <td class="text-end fw-mono">{{ number_format((($row->quantity * $row->rate) - $row->discount), 2) }}</td>
                        
                        @if($invoice->cgst > 0)
                            <td class="text-center fw-mono">{{ number_format($row->cgst_percentage, 1) }}%</td>
                            <td class="text-end fw-mono">{{ number_format($row->cgst_amount, 2) }}</td>
                            <td class="text-center fw-mono">{{ number_format($row->sgst_percentage, 1) }}%</td>
                            <td class="text-end fw-mono">{{ number_format($row->sgst_amount, 2) }}</td>
                        @else
                            <td class="text-center fw-mono">{{ number_format($row->igst_percentage, 1) }}%</td>
                            <td class="text-end fw-mono">{{ number_format($row->igst_amount, 2) }}</td>
                        @endif

                        <td class="text-end fw-bold fw-mono">{{ number_format($row->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Summary & Totals -->
        <div class="row mt-4">
            <div class="col-7">
                <div class="border p-2" style="background-color: #fafafa; font-size: 9px;">
                    <strong>Bank Details for UPI/NEFT:</strong><br>
                    Bank Name: HDFC Bank Ltd<br>
                    A/C Name: VMS ERP Workshop Pvt Ltd<br>
                    A/C No: 50200012345678 | IFSC: HDFC0001234<br>
                    Branch: Automotive Zone, Mumbai
                </div>
            </div>
            <div class="col-5">
                <div class="total-box">
                    <table class="w-100 fw-mono" style="font-size: 10px;">
                        <tr>
                            <td class="py-1">Labour Charges:</td>
                            <td class="text-end py-1">{{ number_format($invoice->labour_amount, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="py-1">Parts Charges:</td>
                            <td class="text-end py-1">{{ number_format($invoice->parts_amount, 2) }}</td>
                        </tr>
                        <tr class="text-danger">
                            <td class="py-1">Discount (-):</td>
                            <td class="text-end py-1">-{{ number_format($invoice->discount, 2) }}</td>
                        </tr>
                        <tr class="border-top">
                            <td class="py-1">Taxable Value:</td>
                            <td class="text-end py-1">{{ number_format($invoice->taxable_amount, 2) }}</td>
                        </tr>
                        @if($invoice->cgst > 0)
                            <tr class="text-success">
                                <td class="py-1">CGST Total:</td>
                                <td class="text-end py-1">+{{ number_format($invoice->cgst, 2) }}</td>
                            </tr>
                            <tr class="text-success">
                                <td class="py-1">SGST Total:</td>
                                <td class="text-end py-1">+{{ number_format($invoice->sgst, 2) }}</td>
                            </tr>
                        @else
                            <tr class="text-success">
                                <td class="py-1">IGST Total:</td>
                                <td class="text-end py-1">+{{ number_format($invoice->igst, 2) }}</td>
                            </tr>
                        @endif
                        @if($invoice->round_off != 0.00)
                            <tr>
                                <td class="py-1">Round Off:</td>
                                <td class="text-end py-1">{{ number_format($invoice->round_off, 2) }}</td>
                            </tr>
                        @endif
                        <tr class="border-top border-dark fs-7 fw-bold">
                            <td class="py-2">Grand Total (INR):</td>
                            <td class="text-end py-2">{{ number_format($invoice->grand_total, 2) }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Declarations & Signs -->
        <div class="row mt-5 pt-3">
            <div class="col-8">
                <p class="mb-0 fw-bold">Declaration:</p>
                <p class="mb-0" style="font-size: 8px;">We declare that this invoice shows the actual price of the goods and services described and that all particulars are true and correct.</p>
            </div>
            <div class="col-4 border-top text-center pt-2">
                <p class="mb-0 fw-bold">For VMS ERP WORKSHOP</p>
                <br><br>
                <small>Authorized Signatory</small>
            </div>
        </div>

        <div class="terms">
            <strong>Terms & Conditions:</strong>
            <ol class="mb-0 ps-3">
                <li>Goods once sold will not be taken back or exchanged.</li>
                <li>Interest @ 18% p.a. will be charged if payment is not made within 15 days of invoice date.</li>
                <li>All disputes are subject to Mumbai Jurisdiction.</li>
            </ol>
        </div>
    </div>

    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 300);
        };
    </script>
</body>
</html>
