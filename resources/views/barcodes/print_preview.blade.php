<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Barcode Labels – JMCL - Jeans Manufacturing Company Ltd.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background-color: #F1F5F9;
            color: #0F172A;
            padding: 20px;
        }

        /* Printable Label Card */
        .label-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
        }

        .label-sheet {
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            padding: 8px 10px;
            page-break-inside: avoid;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Size-specific classes */
        .size-50x25 { width: 190px; height: 95px; }
        .size-50x30 { width: 190px; height: 115px; }
        .size-70x50 { width: 265px; height: 190px; }
        .size-100x75 { width: 380px; height: 285px; }
        .size-custom { width: 265px; height: 190px; }

        .barcode-svg-container svg {
            width: 100%;
            height: auto;
            max-height: 48px;
        }

        /* Screen controls */
        .screen-toolbar {
            max-width: 800px;
            margin: 0 auto 20px auto;
            background: #FFFFFF;
            padding: 12px 20px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            border: none;
        }
        .btn-primary { background: #3478F6; color: #FFFFFF; }
        .btn-primary:hover { background: #2563EB; }
        .btn-secondary { background: #F1F5F9; color: #334155; border: 1px solid #CBD5E1; }

        @media print {
            body {
                background: #FFFFFF;
                padding: 0;
            }
            .screen-toolbar {
                display: none !important;
            }
            .label-grid {
                gap: 4px;
                display: block;
            }
            .label-sheet {
                border: 1px dashed #94A3B8;
                page-break-after: always;
                margin-bottom: 2mm;
            }
        }
    </style>
</head>
<body>

    <!-- Screen Toolbar -->
    <div class="screen-toolbar">
        <div>
            <h3 style="font-size: 14px; font-weight: 800; color: #0F172A;">Barcode Label Print Batch</h3>
            <p style="font-size: 11px; color: #64748B;">Size: <strong>{{ $size }}</strong> &bull; Total Labels: <strong>{{ $copies }} Copies</strong></p>
        </div>
        <div style="display: flex; gap: 8px; align-items: center;">
            <select id="format-switcher" class="btn btn-secondary" style="font-size: 12px; padding: 7px 10px;">
                <option value="both" {{ ($format ?? 'both') === 'both' ? 'selected' : '' }}>QR + Code 128</option>
                <option value="qr" {{ ($format ?? 'both') === 'qr' ? 'selected' : '' }}>QR Code Only</option>
                <option value="barcode" {{ ($format ?? 'both') === 'barcode' ? 'selected' : '' }}>Code 128 Only</option>
            </select>
            <button onclick="window.close()" class="btn btn-secondary">Close</button>
            <button onclick="window.print()" class="btn btn-primary">
                <i data-lucide="printer" style="width: 14px; height: 14px;"></i>
                <span>Print / Save PDF</span>
            </button>
        </div>
    </div>

    <!-- Label Grid -->
    <div class="label-grid">
        @for($i = 0; $i < $copies; $i++)
            <div class="label-sheet size-{{ $size }}">
                <div style="border-bottom: 1px solid #E2E8F0; padding-bottom: 3px; display: flex; justify-content: space-between; align-items: baseline;">
                    <span style="font-size: 7.5px; font-weight: 900; letter-spacing: 0.4px; text-transform: uppercase;">Jeans Manufacturing Co. Ltd.</span>
                    <span style="font-size: 7px; font-weight: 700; color: #64748B; text-transform: uppercase;">{{ $labelData['type_label'] }}</span>
                </div>

                <div style="margin-top: 3px;">
                    <div style="font-size: 10px; font-weight: 800; color: #0F172A; line-height: 1.2; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        {{ $labelData['title'] }}
                    </div>
                    <div style="font-family: 'JetBrains Mono', monospace; font-size: 8px; font-weight: 700; color: #3478F6; margin-top: 1px;">
                        CODE: {{ $labelData['code'] }}
                    </div>

                    @if(!empty($labelData['color']) || !empty($labelData['size']))
                        <div style="font-size: 7.5px; color: #475569; margin-top: 2px;">
                            {{ $labelData['color'] ?? '' }} &bull; {{ $labelData['size'] ?? '' }}
                        </div>
                    @endif

                    @if(!empty($labelData['lot']) && $labelData['lot'] !== 'N/A')
                        <div style="font-size: 7.5px; color: #64748B; font-family: monospace;">
                            {{ $labelData['lot'] }}
                        </div>
                    @endif
                </div>

                <!-- Barcode & QR Code -->
                <div class="barcode-svg-container" data-code="{{ $labelData['barcode'] ?? '' }}" style="margin-top: auto; padding-top: 4px; text-align: center;">
                    <div class="code-flex" style="display: flex; align-items: center; justify-content: center; gap: 6px;">
                        <div class="qr-holder" style="width: 52px; height: 52px; flex-shrink: 0;"></div>
                        <div class="bc-holder" style="flex: 1; min-width: 0;">{!! $labelData['barcode_svg'] !!}</div>
                    </div>
                </div>
            </div>
        @endfor
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    (() => {
        const switcher = document.getElementById('format-switcher');
        const applyFormat = (fmt) => {
            document.querySelectorAll('.barcode-svg-container[data-code]').forEach(box => {
                const qrEl = box.querySelector('.qr-holder');
                const bcEl = box.querySelector('.bc-holder');
                const code = box.dataset.code;
                if (qrEl && window.QRCode && !qrEl.dataset.rendered && code) {
                    new QRCode(qrEl, { text: code, width: 128, height: 128, correctLevel: QRCode.CorrectLevel.M });
                    qrEl.querySelectorAll('img,canvas').forEach(e => { e.style.width = '52px'; e.style.height = '52px'; });
                    qrEl.dataset.rendered = '1';
                }
                if (qrEl) qrEl.style.display = (fmt === 'both' || fmt === 'qr') ? 'block' : 'none';
                if (bcEl) bcEl.style.display = (fmt === 'both' || fmt === 'barcode') ? 'block' : 'none';
            });
        };
        applyFormat(switcher ? switcher.value : 'both');
        if (switcher) switcher.addEventListener('change', () => applyFormat(switcher.value));
    })();
</script>
</body>
</html>
