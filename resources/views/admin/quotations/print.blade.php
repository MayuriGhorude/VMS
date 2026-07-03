<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Quotation: {{ $quotation->quotation_no }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffffff;
            color: #000000;
            font-family: 'Courier New', Courier, monospace;
            font-size: 13px;
            padding: 30px;
        }
        .header-title {
            font-weight: bold;
            font-size: 22px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid #000000;
            padding-bottom: 5px;
        }
        .section-header {
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
            border-bottom: 1px solid #000000;
            padding-bottom: 3px;
            margin-top: 20px;
            margin-bottom: 10px;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 15px;
        }
        .meta-table td {
            padding: 4px 8px;
            vertical-align: top;
        }
        .meta-label {
            font-weight: bold;
            text-transform: uppercase;
            width: 25%;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .data-table th, .data-table td {
            border: 1px solid #000000;
            padding: 6px 8px;
            text-align: left;
        }
        .data-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-transform: uppercase;
        }
        .total-box {
            border: 1px solid #000000;
            padding: 10px;
            margin-top: 15px;
            background-color: #f9f9f9;
        }
        .terms {
            font-size: 11px;
            margin-top: 30px;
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
            <h5 class="mb-0 fw-bold">Quotation Print Preview</h5>
            <small class="text-muted">Adjust print options or save directly to PDF format.</small>
        </div>
        <div>
            <button onclick="window.print()" class="btn btn-primary px-4 rounded-pill">Print / PDF Document</button>
            <button onclick="window.close()" class="btn btn-outline-secondary px-3 rounded-pill">Close Window</button>
        </div>
    </div>

    <!-- Header Block -->
    <div class="row mb-4 align-items-center">
        <div class="col-8">
            <h2 class="fw-bold mb-0">VEHICLE MANAGEMENT SYSTEM (VMS)</h2>
            <p class="text-muted mb-0">123 ERP Workshop Highway, Automotive Zone, IN</p>
            <small>Contact: +91 9998887776 | Email: support@vms-erp.com</small>
        </div>
        <div class="col-4 text-end">
            <div class="header-title">QUOTATION</div>
            <h5 class="fw-bold mt-2 mb-0">{{ $quotation->quotation_no }}</h5>
            <small>Date: {{ \Carbon\Carbon::parse($quotation->quotation_date)->format('M d, Y') }}</small>
        </div>
    </div>

    <!-- Customer & Vehicle Block -->
    <div class="section-header">CUSTOMER & VEHICLE INFORMATION</div>
    <table class="meta-table">
        <tr>
            <td class="meta-label">Customer Name:</td>
            <td>{{ $quotation->customer->customer_name }}</td>
            <td class="meta-label">Registration No:</td>
            <td>{{ $quotation->vehicle->registration_no }}</td>
        </tr>
        <tr>
            <td class="meta-label">Mobile Number:</td>
            <td>{{ $quotation->customer->mobile_no }}</td>
            <td class="meta-label">Validity Period:</td>
            <td>Valid Until {{ \Carbon\Carbon::parse($quotation->valid_until)->format('M d, Y') }}</td>
        </tr>
        <tr>
            <td class="meta-label">Email Address:</td>
            <td>{{ $quotation->customer->email ?? 'N/A' }}</td>
            <td class="meta-label">Linked Job Card:</td>
            <td>{{ $quotation->jobCard->job_card_no ?? 'Direct Quotation' }}</td>
        </tr>
    </table>

    <!-- Complaints Summary -->
    <div class="section-header">SCOPE OF WORK SUMMARY</div>
    <div style="border: 1px solid #000000; padding: 10px; min-height: 50px;" class="mb-4">
        {{ $quotation->complaints }}
    </div>

    <!-- Labours Block -->
    @if(count($quotation->labours) > 0)
        <div class="section-header">ESTIMATED LABOUR SERVICES</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Description</th>
                    <th colspan="2">Labour Charge (Fixed)</th>
                    <th>Discount</th>
                    <th>GST %</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($quotation->labours as $lab)
                    <tr>
                        <td>{{ $lab->workMaster->work_code ?? 'N/A' }}</td>
                        <td>{{ $lab->workMaster->work_name ?? 'N/A' }}</td>
                        <td colspan="2">{{ number_format($lab->labour_charge, 2) }}</td>
                        <td class="text-danger">-{{ number_format($lab->discount, 2) }}</td>
                        <td>{{ number_format($lab->gst_percentage, 2) }}%</td>
                        <td class="text-end fw-bold">{{ number_format($lab->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Materials Block -->
    @if(count($quotation->items) > 0)
        <div class="section-header">ESTIMATED SPARE PARTS & MATERIALS</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Spare Part Description</th>
                    <th>Brand</th>
                    <th>Quantity</th>
                    <th>Unit Rate</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($quotation->items as $itm)
                    <tr>
                        @if($itm->is_external)
                            <td>{{ $itm->hsn_code ?? 'EXT-PART' }}</td>
                            <td>{{ $itm->part_name }} <span class="badge bg-secondary text-dark border border-secondary small ms-1" style="font-size: 0.7rem; color: #000 !important; background-color: #f2f2f2 !important;">External Purchase</span></td>
                            <td>{{ $itm->brand ?? 'N/A' }}</td>
                        @else
                            <td>{{ $itm->item->item_code ?? 'N/A' }}</td>
                            <td>{{ $itm->item->item_name ?? 'N/A' }}</td>
                            <td>{{ $itm->item->brand ?? 'N/A' }}</td>
                        @endif
                        <td>{{ number_format($itm->quantity, 2) }}</td>
                        <td>{{ number_format($itm->rate, 2) }}</td>
                        <td class="text-end fw-bold">{{ number_format($itm->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Estimates Box -->
    <div class="row justify-content-end mt-4">
        <div class="col-5">
            <div class="total-box">
                <table class="w-100">
                    <tr>
                        <td class="fw-bold py-1">Labour Base Total:</td>
                        <td class="text-end py-1">{{ number_format($quotation->labour_total, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold py-1">Parts Base Total:</td>
                        <td class="text-end py-1">{{ number_format($quotation->parts_total, 2) }}</td>
                    </tr>
                    <tr class="text-danger">
                        <td class="fw-bold py-1">Labour Discount (-):</td>
                        <td class="text-end py-1">-{{ number_format($quotation->discount, 2) }}</td>
                    </tr>
                    <tr class="text-success">
                        <td class="fw-bold py-1">Total GST:</td>
                        <td class="text-end py-1">+{{ number_format($quotation->gst, 2) }}</td>
                    </tr>
                    <tr class="border-top border-dark fs-6 fw-bold">
                        <td class="py-2">Grand Total (INR):</td>
                        <td class="text-end py-2">{{ number_format($quotation->grand_total, 2) }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Signatures -->
    <div class="row mt-5 pt-3">
        <div class="col-4 border-top text-center pt-2">
            <small>Customer Acceptance Signature</small>
        </div>
        <div class="col-4"></div>
        <div class="col-4 border-top text-center pt-2">
            <small>Authorized Signature</small>
        </div>
    </div>

    <div class="terms">
        <strong>Terms & Scope:</strong>
        <ol class="mb-0 ps-3">
            <li>Quoted prices are estimates and valid only up to the specified validity date.</li>
            <li>Additional repair jobs identified during execution will require client approval addon.</li>
        </ol>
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
