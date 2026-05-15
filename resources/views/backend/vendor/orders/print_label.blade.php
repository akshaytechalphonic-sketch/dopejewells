<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ucfirst($type) }} Label - {{ $subOrder->order_number }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=Libre+Barcode+128&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --label-width: 4in;
            --label-height: 6in;
            --primary-color: #000;
            --border-width: 1.5pt;
        }

        @page {
            size: 4in 6in;
            margin: 0;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            width: var(--label-width);
            height: var(--label-height);
            background-color: white;
            color: black;
            font-size: 10pt;
            line-height: 1.25;
        }

        .label-outer {
            width: 100%;
            height: 100%;
            padding: 0.2in;
            display: flex;
            flex-direction: column;
        }

        .label-box {
            border: var(--border-width) solid #000;
            height: 100%;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Top Header */
        .top-row {
            display: flex;
            border-bottom: var(--border-width) solid #000;
            height: 0.8in;
        }

        .service-type {
            width: 0.8in;
            border-right: var(--border-width) solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24pt;
            font-weight: 800;
        }

        .logo-section {
            flex: 1;
            padding: 8pt;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-name {
            font-size: 12pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .label-meta {
            font-size: 7.5pt;
            text-transform: uppercase;
            font-weight: 600;
            color: #444;
        }

        /* Address Sections */
        .return-section {
            padding: 8pt;
            font-size: 7.5pt;
            border-bottom: 0.5pt solid #000;
        }

        .ship-to-section {
            flex: 1;
            padding: 15pt 10pt;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .section-label {
            font-size: 8pt;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 4pt;
            text-decoration: underline;
        }

        .recipient-name {
            font-size: 14pt;
            font-weight: 800;
            margin-bottom: 4pt;
            text-transform: uppercase;
        }

        .recipient-address {
            font-size: 11pt;
            font-weight: 400;
            line-height: 1.4;
        }

        .recipient-phone {
            margin-top: 6pt;
            font-size: 10pt;
            font-weight: 600;
        }

        /* Barcode Area */
        .barcode-area {
            border-top: var(--border-width) solid #000;
            padding: 10pt;
            text-align: center;
            background: #fff;
        }

        .barcode-container {
            font-family: 'Libre Barcode 128', cursive;
            font-size: 48pt;
            line-height: 1;
            margin: 5pt 0;
        }

        .tracking-id {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11pt;
            font-weight: 800;
            letter-spacing: 2px;
        }

        /* Footer */
        .footer-row {
            display: flex;
            border-top: var(--border-width) solid #000;
            font-size: 7pt;
            text-transform: uppercase;
            background: #eee;
        }

        .footer-cell {
            flex: 1;
            padding: 4pt 8pt;
            border-right: 0.5pt solid #000;
        }

        .footer-cell:last-child {
            border-right: none;
        }

        @media print {
            .no-print { display: none !important; }
            body { -webkit-print-color-adjust: exact; }
        }

        .btn-print {
            position: fixed;
            bottom: 25px;
            right: 25px;
            background: #000;
            color: #fff;
            border: none;
            padding: 12px 24px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 1000;
        }
    </style>
</head>
<body onload="window.print()">
    @php
        $shipping = $subOrder->order->shippingAddress;
        $vendor = $subOrder->vendor;
        
        if ($type === 'shipping') {
            $fromName = $vendor->shop_name;
            $fromAddr = $vendor->address . ", " . $vendor->city;
            $fromState = $vendor->state . " " . $vendor->zip;
            $fromPhone = $vendor->phone;
            
            $toName = $shipping->full_name ?? ($subOrder->order->customer->name ?? 'Recipient');
            $toAddr = $shipping->street;
            $toCityState = $shipping->city . ", " . ($shipping->state?->name ?? $shipping->state_name) . " " . $shipping->postal_code;
            $toCountry = $shipping->country?->name ?? $shipping->country_name;
            $toPhone = $shipping->phone;
            $serviceShort = "STD";
        } else {
            $fromName = $shipping->full_name ?? ($subOrder->order->customer->name ?? 'Recipient');
            $fromAddr = $shipping->street . ", " . $shipping->city;
            $fromState = ($shipping->state?->name ?? $shipping->state_name) . " " . $shipping->postal_code;
            $fromPhone = $shipping->phone;
            
            $toName = $vendor->shop_name;
            $toAddr = $vendor->address;
            $toCityState = $vendor->city . ", " . $vendor->state . " " . $vendor->zip;
            $toCountry = $vendor->country;
            $toPhone = $vendor->phone;
            $serviceShort = "RTN";
        }
        $tracking = $subOrder->tracking_number ?? $subOrder->order_number;
    @endphp

    <div class="label-outer">
        <div class="label-box">
            <!-- Header Row -->
            <div class="top-row">
                <div class="service-type">{{ $serviceShort }}</div>
                <div class="logo-section">
                    <div class="brand-name">E-Shop Premium</div>
                    <div class="label-meta">{{ ucfirst($type) }} Fulfillment | #{{ $subOrder->order_number }}</div>
                </div>
            </div>

            <!-- Return Address -->
            <div class="return-section">
                <div style="font-weight: 800; font-size: 6.5pt;">FROM:</div>
                <div>{{ $fromName }}</div>
                <div>{{ $fromAddr }} | {{ $fromState }}</div>
            </div>

            <!-- Ship To -->
            <div class="ship-to-section">
                <div class="section-label">Ship To:</div>
                <div class="recipient-name">{{ $toName }}</div>
                <div class="recipient-address">
                    {{ $toAddr }}<br>
                    <strong>{{ $toCityState }}</strong><br>
                    {{ $toCountry }}
                </div>
                <div class="recipient-phone">
                    <i class="bi bi-telephone-fill" style="font-size: 8pt;"></i> {{ $toPhone }}
                </div>
            </div>

            <!-- Barcode Section -->
            <div class="barcode-area">
                <div class="barcode-container">{{ $tracking }}</div>
                <div class="tracking-id">{{ $tracking }}</div>
                <div style="font-size: 7pt; font-weight: 800; margin-top: 4pt;">SCAN TO TRACK SHIPMENT</div>
            </div>

            <!-- Footer Meta -->
            <div class="footer-row">
                <div class="footer-cell">
                    <strong>Weight</strong><br>
                    {{ $subOrder->items->sum('quantity') }} Items
                </div>
                <div class="footer-cell">
                    <strong>Date</strong><br>
                    {{ date('D, M d, Y') }}
                </div>
                <div class="footer-cell" style="background: #000; color: #fff; text-align: center;">
                    <strong style="font-size: 9pt;">{{ $subOrder->id }}</strong>
                </div>
            </div>
        </div>
    </div>

    <button onclick="window.print()" class="btn-print no-print">
        <i class="bi bi-printer-fill"></i> Print Label
    </button>
</body>
</html>
