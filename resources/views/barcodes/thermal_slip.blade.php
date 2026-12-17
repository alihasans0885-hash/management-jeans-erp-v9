<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $slip['type_title'] }} – {{ $slip['slip_no'] }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'JetBrains Mono', monospace;
            background: #F1F5F9;
            color: #000000;
            padding: 20px;
            font-size: 11px;
            line-height: 1.3;
        }

        .screen-toolbar {
            max-width: 400px;
            margin: 0 auto 16px auto;
            background: #FFFFFF;
            padding: 10px 16px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
            font-family: -apple-system, sans-serif;
        }

        .btn {
            padding: 6px 12px;
            font-size: 12px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            border: none;
        }
        .btn-primary { background: #3478F6; color: #FFF; }
        .btn-secondary { background: #E2E8F0; color: #1E293B; }

        .receipt-container {
            background: #FFFFFF;
            margin: 0 auto;
            padding: 12px 14px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }

        .width-80mm { width: 300px; }
        .width-58mm { width: 220px; font-size: 10px; }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .dashed-line {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        .double-line {
            border-top: 2px double #000;
            margin: 8px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 6px 0;
        }
        th {
            border-bottom: 1px dashed #000;
            padding: 4px 0;
            text-align: left;
            font-size: 10px;
        }
        td {
            padding: 4px 0;
            vertical-align: top;
        }

        .barcode-container svg {
            width: 100%;
            max-height: 40px;
        }

        @media print {
            body {
                background: #FFFFFF;
                padding: 0;
            }
            .screen-toolbar {
                display: none !important;
            }
            .receipt-container {
                box-shadow: none;
                padding: 4px;
                width: 100% !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body>

    <!-- Screen Toolbar -->
    <div class="screen-toolbar">
        <div>
            <span style="font-size: 12px; font-weight: bold;">Thermal Slip Printer</span>
            <div style="font-size: 10px; color: #64748B;">Width: {{ $paperWidth }}</div>
        </div>
        <div style="display: flex; gap: 6px;">
            <button onclick="window.close()" class="btn btn-secondary">Close</button>
            <button onclick="window.print()" class="btn btn-primary">Print Slip</button>
        </div>
    </div>

    <!-- Thermal Receipt Body -->
    <div class="receipt-container width-{{ $paperWidth }}">
        <div class="text-center">
            @php $slipLogo = $sidebarOrg['logo'] ?? ($org?->logo ? asset('storage/' . $org->logo) : null); @endphp
            @if($slipLogo)
                <img src="{{ $slipLogo }}" alt="Jeans Manufacturing Company Ltd." style="max-height:36px;width:auto;margin:0 auto 4px;object-fit:contain;">
            @endif
            <h2 style="font-size: 12px; font-weight: 900; letter-spacing: 0.4px;">JEANS MANUFACTURING COMPANY LTD.</h2>
            <p style="font-size: 9px;">{{ $org->address ?? 'Dhaka, Bangladesh' }}</p>
            <p style="font-size: 9px;">Tel: {{ $org->phone ?? '+880 1775743148' }}</p>
            <div class="dashed-line"></div>
            <h3 style="font-size: 11px; font-weight: 800; text-transform: uppercase;">{{ $slip['type_title'] }}</h3>
            <div style="font-size: 10px; font-weight: bold; margin-top: 2px;">{{ $slip['slip_no'] }}</div>
        </div>

        <div class="dashed-line"></div>

        <div style="font-size: 9.5px; line-height: 1.4;">
            <div>DATE: {{ $slip['date'] }}</div>
            <div>STORE: {{ $slip['warehouse'] }}</div>
            <div>PARTY: {{ $slip['recipient'] }}</div>
            <div>OPERATOR: {{ $slip['user'] }}</div>
        </div>

        <div class="dashed-line"></div>

        <table>
            <thead>
                <tr>
                    <th>ITEM</th>
                    <th class="text-right">QTY</th>
                </tr>
            </thead>
            <tbody>
                @foreach($slip['items'] as $item)
                    <tr>
                        <td>
                            <div style="font-weight: bold;">{{ $item['name'] }}</div>
                            <div style="font-size: 8.5px; color: #333;">{{ $item['sku'] }}</div>
                        </td>
                        <td class="text-right" style="font-weight: bold; white-space: nowrap;">
                            {{ $item['qty'] }} {{ $item['unit'] }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="dashed-line"></div>

        <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 11px;">
            <span>TOTAL QUANTITY:</span>
            <span>{{ number_format($slip['total_qty']) }} Units</span>
        </div>

        <div class="double-line"></div>

        <!-- Barcode & QR Code -->
        <div class="barcode-container text-center" style="margin: 8px 0; display:flex; align-items:center; justify-content:center; gap:8px;">
            <div id="thermal-qr" style="width:48px; height:48px; flex-shrink:0;"></div>
            <div style="flex:1; min-width:0;">{!! $slip['barcode_svg'] !!}</div>
        </div>

        <div class="dashed-line"></div>

        <div style="margin-top: 20px; display: flex; justify-content: space-between; font-size: 8.5px; text-align: center;">
            <div style="border-top: 1px dotted #000; width: 45%; padding-top: 2px;">STORE INCHARGE</div>
            <div style="border-top: 1px dotted #000; width: 45%; padding-top: 2px;">RECEIVED BY</div>
        </div>

        <div class="text-center" style="margin-top: 15px; font-size: 8px; color: #555;">
            *** {{ $org->name ?? 'JMCL' }} INDUSTRIAL ERP SYSTEM ***
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        if (window.QRCode) {
            new QRCode(document.getElementById('thermal-qr'), {
                text: @json($slip['barcode']),
                width: 96,
                height: 96,
                correctLevel: QRCode.CorrectLevel.M
            });
            document.querySelectorAll('#thermal-qr img, #thermal-qr canvas').forEach(el => {
                el.style.width = '48px';
                el.style.height = '48px';
            });
        }
    </script>
</body>
</html>
