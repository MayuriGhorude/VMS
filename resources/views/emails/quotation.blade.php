<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Quotation: {{ $quotation->quotation_no }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333333;
            margin: 0;
            padding: 20px;
            background-color: #f9f9f9;
        }
        .container {
            max-width: 650px;
            margin: 0 auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
        }
        h2 {
            margin-top: 0;
            color: #0d6efd;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 8px;
        }
        .meta-info {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .meta-info td {
            padding: 6px 0;
        }
        .label {
            font-weight: bold;
            color: #555555;
            width: 30%;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .table th, .table td {
            border: 1px solid #dddddd;
            padding: 8px 10px;
            text-align: left;
        }
        .table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .summary-box {
            float: right;
            width: 50%;
            margin-top: 15px;
            background: #f8f9fa;
            border: 1px solid #dddddd;
            padding: 15px;
            border-radius: 4px;
        }
        .summary-box td {
            padding: 4px 0;
        }
        .footer {
            clear: both;
            margin-top: 40px;
            font-size: 12px;
            color: #777777;
            text-align: center;
            border-top: 1px dashed #dddddd;
            padding-top: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>REPAIR ESTIMATION QUOTATION</h2>
    <p>Dear Customer,</p>
    <p>Please find below the cost estimations for your vehicle repair works as requested. Let us know if you approve this quotation to begin service operations.</p>
    
    <table class="meta-info">
        <tr>
            <td class="label">Quotation No:</td>
            <td><strong>{{ $quotation->quotation_no }}</strong></td>
        </tr>
        <tr>
            <td class="label">Quotation Date:</td>
            <td>{{ \Carbon\Carbon::parse($quotation->quotation_date)->format('M d, Y') }}</td>
        </tr>
        <tr>
            <td class="label">Valid Until:</td>
            <td>{{ \Carbon\Carbon::parse($quotation->valid_until)->format('M d, Y') }}</td>
        </tr>
        <tr>
            <td class="label">Customer Name:</td>
            <td>{{ $quotation->customer->customer_name }}</td>
        </tr>
        <tr>
            <td class="label">Vehicle Registration:</td>
            <td>{{ $quotation->vehicle->registration_no }}</td>
        </tr>
        <tr>
            <td class="label">Complaints:</td>
            <td>{{ $quotation->complaints }}</td>
        </tr>
    </table>

    <!-- Labours Block -->
    @if(count($quotation->labours) > 0)
        <h3>Labour Estimations</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Labour Service</th>
                    <th>Hours</th>
                    <th>Rate</th>
                    <th style="text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($quotation->labours as $lab)
                    <tr>
                        <td>{{ $lab->workMaster->work_name ?? 'N/A' }}</td>
                        <td>{{ number_format($lab->labour_hours, 2) }}</td>
                        <td>{{ number_format($lab->labour_rate, 2) }}</td>
                        <td style="text-align: right;">{{ number_format($lab->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Materials Block -->
    @if(count($quotation->items) > 0)
        <h3>Parts & Materials Estimations</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Spare Part Description</th>
                    <th>Quantity</th>
                    <th>Rate</th>
                    <th style="text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($quotation->items as $itm)
                    <tr>
                        <td>{{ $itm->item->item_name ?? 'N/A' }}</td>
                        <td>{{ number_format($itm->quantity, 2) }}</td>
                        <td>{{ number_format($itm->rate, 2) }}</td>
                        <td style="text-align: right;">{{ number_format($itm->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Summary box -->
    <div class="summary-box">
        <table style="width: 100%;">
            <tr>
                <td style="color: #666;">Labour Base:</td>
                <td style="text-align: right; font-family: monospace;">{{ number_format($quotation->labour_total, 2) }}</td>
            </tr>
            <tr>
                <td style="color: #666;">Parts Base:</td>
                <td style="text-align: right; font-family: monospace;">{{ number_format($quotation->parts_total, 2) }}</td>
            </tr>
            <tr>
                <td style="color: #c92a2a;">Discount (-):</td>
                <td style="text-align: right; font-family: monospace; color: #c92a2a;">-{{ number_format($quotation->discount, 2) }}</td>
            </tr>
            <tr>
                <td style="color: #2b8a3e;">GST Total (+):</td>
                <td style="text-align: right; font-family: monospace; color: #2b8a3e;">+{{ number_format($quotation->gst, 2) }}</td>
            </tr>
            <tr style="font-weight: bold; border-top: 1px solid #ddd;">
                <td style="padding-top: 8px;">Grand Total:</td>
                <td style="text-align: right; padding-top: 8px; font-family: monospace; color: #0d6efd;">INR {{ number_format($quotation->grand_total, 2) }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>This is a system generated quotation document sent from Vehicle Management System (VMS) Portal.</p>
        <p>&copy; {{ date('Y') }} VMS ERP Workshop Portal. All rights reserved.</p>
    </div>
</div>

</body>
</html>
