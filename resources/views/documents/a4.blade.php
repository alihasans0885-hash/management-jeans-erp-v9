<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $doc['title'] }} — {{ $doc['number'] }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', -apple-system, sans-serif; background: #F1F5F9; color: #172A4A; padding: 24px; font-size: 12px; line-height: 1.45; }
        .toolbar { max-width: 820px; margin: 0 auto 16px; background: #fff; padding: 12px 18px; border-radius: 12px; border: 1px solid #DEE4EE; display: flex; justify-content: space-between; align-items: center; }
        .btn { padding: 8px 16px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; border: none; text-decoration: none; }
        .btn-primary { background: #254B85; color: #fff; }
        .btn-secondary { background: #F1F5F9; color: #172A4A; border: 1px solid #CBD5E1; }
        .sheet { max-width: 820px; margin: 0 auto; background: #fff; padding: 36px 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(23,42,74,.08); }
        .head { display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; padding-bottom: 18px; border-bottom: 3px solid #172A4A; }
        .brand h1 { font-size: 20px; font-weight: 800; color: #172A4A; }
        .brand p { font-size: 11px; color: #5B6B85; margin-top: 2px; }
        .doc-meta { text-align: right; }
        .doc-badge { display: inline-block; background: #D9902F; color: #fff; font-size: 10px; font-weight: 800; letter-spacing: .08em; padding: 4px 10px; border-radius: 4px; }
        .doc-no { font-family: 'JetBrains Mono', monospace; font-size: 18px; font-weight: 700; color: #254B85; margin-top: 6px; }
        .grid-2 { display: grid; grid-template-columns: 1fr auto; gap: 20px; padding: 18px 0; border-bottom: 1px solid #DEE4EE; align-items: center; }
        .party h3 { font-size: 10px; text-transform: uppercase; letter-spacing: .06em; color: #5B6B85; margin-bottom: 4px; }
        .party strong { font-size: 14px; color: #172A4A; display: block; margin-bottom: 3px; }
        .party p { font-size: 11px; color: #475569; }
        .qr-box { text-align: center; }
        .qr-box span { display: block; font-size: 9px; color: #64748B; margin-top: 4px; font-family: 'JetBrains Mono', monospace; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th { background: #172A4A; color: #fff; font-size: 10px; text-transform: uppercase; letter-spacing: .05em; padding: 9px 10px; text-align: left; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        td { padding: 9px 10px; border-bottom: 1px solid #E2E8F0; font-size: 11.5px; }
        tr:nth-child(even) td { background: #F8FAFC; }
        .num { text-align: right; font-family: 'JetBrains Mono', monospace; }
        .summary { display: flex; justify-content: space-between; gap: 24px; margin-top: 10px; }
        .notes { flex: 1; font-size: 11px; color: #475569; background: #F8FAFC; padding: 12px; border-radius: 8px; border: 1px solid #E2E8F0; }
        .totals { width: 270px; }
        .totals div { display: flex; justify-content: space-between; padding: 5px 0; font-size: 12px; }
        .totals .grand { border-top: 2px solid #172A4A; border-bottom: 2px solid #172A4A; font-weight: 800; font-size: 14px; color: #172A4A; padding: 8px 0; margin: 4px 0; }
        .sigs { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; margin-top: 56px; text-align: center; }
        .sigs div { border-top: 1px solid #334155; padding-top: 6px; font-size: 11px; font-weight: 600; color: #334155; }
        @media print {
            @page { size: A4 portrait; margin: 12mm; }
            body { background: #fff; padding: 0; }
            .toolbar { display: none !important; }
            .sheet { box-shadow: none; padding: 0; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <div>
            <strong>{{ $doc['title'] }}</strong> &bull; <span style="font-family: monospace;">{{ $doc['number'] }}</span>
        </div>
        <div style="display:flex; gap:8px;">
            <button onclick="window.close()" class="btn btn-secondary">Close</button>
            <button onclick="window.print()" class="btn btn-primary">Print / Save as PDF</button>
        </div>
    </div>

    <div class="sheet">
        <div class="head">
            <div class="brand" style="display:flex;align-items:flex-start;gap:14px;">
                @php $logoUrl = $sidebarOrg['logo'] ?? ($org?->logo ? asset('storage/' . $org->logo) : null); @endphp
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Jeans Manufacturing Company Ltd." style="max-height:54px;width:auto;max-width:130px;object-fit:contain;border-radius:6px;border:1px solid #E2E8F0;padding:4px;background:#fff;">
                @endif
                <div>
                    <h1>Jeans Manufacturing Company Ltd.</h1>
                    <p>{{ $org->tagline ?? 'Industrial Denim Manufacturing & Export ERP' }}</p>
                    <p>{{ $org->address ?? 'Dhaka, Bangladesh' }} {{ $org->phone ? ' • ' . $org->phone : '' }}</p>
                    <p>Warehouse: <strong>{{ $doc['warehouse'] }}</strong></p>
                </div>
            </div>
            <div class="doc-meta">
                <span class="doc-badge">{{ $doc['title'] }}</span>
                <div class="doc-no">{{ $doc['number'] }}</div>
                <p style="font-size:11px; color:#475569; margin-top:4px;">Date: <strong>{{ $doc['date'] }}</strong> &bull; Status: <strong>{{ $doc['status'] }}</strong></p>
            </div>
        </div>

        <div class="grid-2">
            <div class="party">
                <h3>{{ $doc['party_label'] }}</h3>
                <strong>{{ $doc['party_name'] }}</strong>
                @foreach($doc['party_meta'] as $line)
                    <p>{{ $line }}</p>
                @endforeach
            </div>
            <div class="qr-box">
                <div id="doc-qr"></div>
                <span>VERIFY: {{ $doc['number'] }}</span>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width:36px;">#</th>
                    <th>Description / Item</th>
                    <th>SKU</th>
                    <th class="num">Qty</th>
                    @if($doc['show_money'])
                        <th class="num">Unit Price</th>
                        <th class="num">Line Total</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($doc['items'] as $idx => $item)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td><strong>{{ $item['name'] }}</strong></td>
                        <td style="font-family:'JetBrains Mono', monospace; color:#475569;">{{ $item['sku'] }}</td>
                        <td class="num">{{ number_format($item['qty'], 2) }} {{ $item['unit'] }}</td>
                        @if($doc['show_money'])
                            <td class="num">{{ $cur }}{{ number_format($item['price'], 2) }}</td>
                            <td class="num"><strong>{{ $cur }}{{ number_format($item['total'], 2) }}</strong></td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <div class="notes">
                <strong>Terms &amp; Remarks:</strong>
                <p style="margin-top:4px;">{{ $doc['notes'] ?: 'Goods checked and verified against factory quality standards.' }}</p>
            </div>
            @if($doc['show_money'])
                <div class="totals">
                    <div><span>Subtotal</span><span>{{ $cur }}{{ number_format($doc['subtotal'], 2) }}</span></div>
                    @if($doc['discount'] > 0)
                        <div><span>Discount</span><span>-{{ $cur }}{{ number_format($doc['discount'], 2) }}</span></div>
                    @endif
                    @if($doc['tax'] > 0)
                        <div><span>Tax / VAT</span><span>{{ $cur }}{{ number_format($doc['tax'], 2) }}</span></div>
                    @endif
                    <div class="grand"><span>Grand Total</span><span>{{ $cur }}{{ number_format($doc['total'], 2) }}</span></div>
                    <div><span>Paid</span><span style="color:#16A36A; font-weight:700;">{{ $cur }}{{ number_format($doc['paid'], 2) }}</span></div>
                    <div><span>Balance Due</span><span style="color:#E5484D; font-weight:700;">{{ $cur }}{{ number_format($doc['due'], 2) }}</span></div>
                </div>
            @endif
        </div>

        <div class="sigs">
            <div>Prepared By</div>
            <div>Checked By</div>
            <div>Authorized Signatory</div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        if (window.QRCode) {
            new QRCode(document.getElementById('doc-qr'), {
                text: @json($type . ':' . $doc['number'] . ':' . $doc['total']),
                width: 72,
                height: 72,
                correctLevel: QRCode.CorrectLevel.M
            });
        }
    </script>
</body>
</html>
