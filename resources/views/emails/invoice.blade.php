<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tax Invoice: {{ $invoice->invoice_no }}</title>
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
            color: #198754;
            border-bottom: 2px solid #198754;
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
    <h2>TAX INVOICE</h2>
    <p>Dear {{ $invoice->customer->customer_name }},</p>
    <p>Please find below the bill summary of service tax invoice: <strong>{{ $invoice->invoice_no }}</strong> for your vehicle <strong>{{ $invoice->vehicle->registration_no }}</strong>.</p>
    
    <table class="meta-info">
        <tr>
            <td class="label">Invoice No:</td>
            <td><strong>{{ $invoice->invoice_no }}</strong></td>
        </tr>
        <tr>
            <td class="label">Invoice Date:</td>
            <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('M d, Y') }}</td>
        </tr>
        <tr>
            <td class="label">Job Card Link:</td>
            <td>{{ $invoice->jobCard->job_card_no }}</td>
        </tr>
        <tr>
            <td class="label">Payment Mode:</td>
            <td>{{ $invoice->payment_mode }}</td>
        </tr>
        <tr>
            <td class="label">Payment Status:</td>
            <td><strong>{{ $invoice->payment_status }}</strong></td>
        </tr>
    </table>

    <!-- Summary Box -->
    <div class="summary-box">
        <table style="width: 100%;">
            <tr>
                <td style="color: #666;">Labour charges:</td>
                <td style="text-align: right; font-family: monospace;">{{ number_format($invoice->labour_amount, 2) }}</td>
            </tr>
            <tr>
                <td style="color: #666;">Parts charges:</td>
                <td style="text-align: right; font-family: monospace;">{{ number_format($invoice->parts_amount, 2) }}</td>
            </tr>
            <tr>
                <td style="color: #c92a2a;">Discount (-):</td>
                <td style="text-align: right; font-family: monospace; color: #c92a2a;">-{{ number_format($invoice->discount, 2) }}</td>
            </tr>
            <tr>
                <td style="color: #666;">Taxable base:</td>
                <td style="text-align: right; font-family: monospace;">{{ number_format($invoice->taxable_amount, 2) }}</td>
            </tr>
            @if($invoice->cgst > 0)
                <tr>
                    <td style="color: #2b8a3e;">CGST (+):</td>
                    <td style="text-align: right; font-family: monospace; color: #2b8a3e;">+{{ number_format($invoice->cgst, 2) }}</td>
                </tr>
                <tr>
                    <td style="color: #2b8a3e;">SGST (+):</td>
                    <td style="text-align: right; font-family: monospace; color: #2b8a3e;">+{{ number_format($invoice->sgst, 2) }}</td>
                </tr>
            @else
                <tr>
                    <td style="color: #2b8a3e;">IGST (+):</td>
                    <td style="text-align: right; font-family: monospace; color: #2b8a3e;">+{{ number_format($invoice->igst, 2) }}</td>
                </tr>
            @endif
            @if($invoice->round_off != 0.00)
                <tr>
                    <td style="color: #666;">Round Off:</td>
                    <td style="text-align: right; font-family: monospace;">{{ number_format($invoice->round_off, 2) }}</td>
                </tr>
            @endif
            <tr style="font-weight: bold; border-top: 1px solid #ddd;">
                <td style="padding-top: 8px;">Grand Total:</td>
                <td style="text-align: right; padding-top: 8px; font-family: monospace; color: #198754;">INR {{ number_format($invoice->grand_total, 2) }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>This is a system generated tax invoice sent from Vehicle Management System (VMS) Portal.</p>
        <p>&copy; {{ date('Y') }} VMS ERP Workshop Portal. All rights reserved.</p>
    </div>
</div>

</body>
</html>
