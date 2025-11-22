<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $po->po_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; margin: 30px; line-height: 1.4; }
        table { width: 100%; border-collapse: collapse; }
        .border { border: 1px solid #000; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        th, td { padding: 8px; }
        .logo { height: 70px; }
        .aop { width: 100px; height: 100px; object-fit: cover; margin: 5px; border: 1px solid #000; }
        .summary { background-color: #f0f0f0; }
    </style>
</head>
<body>

<table width="100%">
    <tr>
        <td width="60%">
            @if($setting->company_logo)
                <img src="{{ public_path('storage/'.ltrim(str_replace('/storage/', '', $setting->company_logo), '/')) }}" class="logo">
            @endif
            <h2 style="margin:5px 0">{{ $setting->company_name }}</h2>
            {{ $setting->company_address }}
        </td>
        <td width="40%" class="text-right">
            <strong>Purchase Order :</strong> {{ $po->po_number }}<br>
            <strong>PO Date :</strong> {{ $po->po_date->format('d.m.Y') }}<br>
            <strong>Season :</strong> {{ $po->season }}<br>
            <strong>Ship Date :</strong> {{ $po->shipment_date?->format('d.m.Y') ?? '' }}
        </td>
    </tr>
</table>

<table width="100%" class="border" style="margin-top:20px;">
    <tr>
        <td class="border"><strong>Vendor</strong><br>{{ $po->vendor->name }}</td>
        <td class="border"><strong>Factory</strong><br>{{ $po->vendor->factory_address }}</td>
        <td class="border"><strong>Ship-To</strong><br>Boat From Bangladesh</td>
    </tr>
    <tr>
        <td class="border">Ship Via : Boat From Bangladesh</td>
        <td class="border">Shipment Terms : FOB/CHN/DDP</td>
        <td class="border">Payment Terms : LC At Sight Or TT<br>Currency : USD</td>
    </tr>
</table>

<table width="100%" style="margin-top:15px;">
    <tr>
        <td class="border summary"><strong>Total Qty/PC:</strong> {{ number_format($po->total_pcs) }}</td>
        <td class="border summary"><strong>Total Qty/DZ:</strong> {{ number_format($po->total_pcs/12, 2) }}</td>
        <td class="border summary"><strong>Price/PC:</strong> ${{ $po->total_pcs > 0 ? number_format($po->total_amount / $po->total_pcs, 3) : '0.000' }}</td>
        <td class="border summary"><strong>Total Cost:</strong> ${{ number_format($po->total_amount, 2) }}</td>
    </tr>
</table>

<table width="100%" class="border" style="margin-top:15px;">
    <tr>
        <td width="30%" class="border"><strong>Style:</strong> {{ $po->style_no }}</td>
        <td width="70%" class="border"><strong>Description:</strong> {{ $po->description }}<br>{{ $po->fabric_details }}</td>
    </tr>
</table>

<div class="text-center" style="margin:20px 0;">
    @foreach($po->breakdowns as $b)
        @if($b->images)
            @foreach(json_decode($b->images) as $img)
                <img src="{{ public_path('storage/'.$img) }}" class="aop">
            @endforeach
        @endif
    @endforeach
</div>

@php
    $first = $po->breakdowns->first();
    $sizes = $first && $first->custom_sizes ? json_decode($first->custom_sizes, true) : ['S','M','L','XL','XXL'];
@endphp

<table width="100%" class="border">
    <thead style="background:#ddd;">
        <tr>
            <th class="border">Color</th>
            @foreach($sizes as $s)<th class="border">{{ $s }}</th>@endforeach
            <th class="border">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($po->breakdowns as $b)
            @php $qty = json_decode($b->size_quantities, true) ?: []; @endphp
            <tr>
                <td class="border text-center bold">{{ $b->color_aop }}</td>
                @foreach($sizes as $s)
                    <td class="border text-center">{{ $qty[$s] ?? 0 }}</td>
                @endforeach
                <td class="border text-center bold">{{ $b->total_per_color }}</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr class="bold">
            <td colspan="{{ count($sizes) + 1 }}" class="border text-right">Grand Total</td>
            <td class="border text-center">{{ number_format($po->total_pcs) }}</td>
        </tr>
    </tfoot>
</table>

<div style="margin-top:30px;">
    <p><strong>Size Assortment / Packing Instruction</strong><br>{{ $po->packing_instruction }}</p>
</div>

<table width="100%" style="margin-top:80px;">
    <tr>
        <td>Confirmed By Buyer ________________________</td>
        <td class="text-right">Confirmed By Seller ________________________</td>
    </tr>
</table>

</body>
</html>