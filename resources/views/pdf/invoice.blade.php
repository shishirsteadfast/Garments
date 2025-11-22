<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; margin: 50px; line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; }
        .border { border: 1px solid #000; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        th, td { padding: 12px; }
        .title { font-size: 32px; }
        .highlight { background-color: #f0f0f0; }
    </style>
</head>
<body>

<div class="text-center">
    <h1 class="bold">{{ $setting->company_name }}</h1>
    <p>{{ $setting->company_address }}</p>
    <h2 class="title bold">PROFORMA INVOICE</h2>
</div>

<table width="100%" style="margin-top:30px;">
    <tr>
        <td><strong>No. {{ $invoice->invoice_number }}</strong> Date: {{ $invoice->invoice_date->format('d.m.Y') }}</td>
        <td class="text-right"><strong>INVOICE NUMBER:</strong><br>{{ $invoice->invoice_number }}</td>
    </tr>
</table>

<div style="margin-top:40px;">
    <p><strong>FROM (BENEFICIARY):</strong><br>{{ $setting->company_name }}</p>
    <p><strong>BENEFICIARY BANK DETAILS:</strong><br>{{ nl2br($setting->bank_details) }}</p>
</div>

<table width="100%" class="border" style="margin-top:40px;">
    <thead>
        <tr class="bold">
            <th class="border">Si No.</th>
            <th class="border">Description</th>
            <th class="border">EXPORT QTY</th>
            <th class="border">EXPORT VALUE</th>
            <th class="border">AGENT COMMISSION</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="border text-center">1</td>
            <td class="border">
                {{ $po->description }}<br>
                {{ $po->fabric_details }}
            </td>
            <td class="border text-center">{{ number_format($po->total_pcs) }} Pcs</td>
            <td class="border text-right">$ {{ number_format($po->total_amount, 2) }}</td>
            <td class="border text-right">$ {{ number_format($invoice->agent_commission_amount, 2) }}</td>
        </tr>
        <tr class="bold">
            <td colspan="2" class="border text-right">TOTAL QUANTITY:</td>
            <td class="border text-center">{{ number_format($po->total_pcs) }}</td>
            <td class="border text-right">$ {{ number_format($po->total_amount, 2) }}</td>
            <td class="border text-right">$ {{ number_format($invoice->agent_commission_amount, 2) }}</td>
        </tr>
        <tr>
            <td colspan="4" class="border text-right">13% HST:</td>
            <td class="border text-right">$ {{ number_format($invoice->hst_amount, 2) }}</td>
        </tr>
        <tr class="bold highlight">
            <td colspan="4" class="border text-right">TOTAL AMOUNT:</td>
            <td class="border text-right">$ {{ number_format($invoice->net_amount, 2) }}</td>
        </tr>
    </tbody>
</table>

<p style="margin-top:40px;"><strong>TERMS OF PAYMENT:</strong> 120 DAYS FROM THE DATE OF INVOICE.</p>
<p class="bold" style="font-size:20px;">Total amount USD {{ number_format($invoice->net_amount, 2) }}.</p>

<div style="margin-top:120px;">
    <p>Authorised Signature ___________________________</p>
</div>

</body>
</html>