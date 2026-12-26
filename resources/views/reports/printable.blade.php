<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} – JMCL - Jeans Manufacturing Company Ltd.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: #F8FAFC;
            color: #0F172A;
            padding: 24px;
            font-size: 11px;
            line-height: 1.4;
        }

        .screen-toolbar {
            max-width: 900px;
            margin: 0 auto 20px auto;
            background: #FFFFFF;
            padding: 12px 20px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            border: none;
        }
        .btn-primary { background: #3478F6; color: #FFFFFF; }
        .btn-primary:hover { background: #2563EB; }
        .btn-secondary { background: #F1F5F9; color: #334155; border: 1px solid #CBD5E1; }

        .report-page {
            max-width: {{ $orientation === 'landscape' ? '1120px' : '880px' }};
            margin: 0 auto;
            background: #FFFFFF;
            padding: 32px 36px;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid #E2E8F0;
        }

        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 16px;
            border-bottom: 2px solid #0F172A;
            margin-bottom: 20px;
        }

        .company-title {
            font-size: 18px;
            font-weight: 900;
            color: #0F172A;
            letter-spacing: -0.5px;
        }

        .report-meta {
            text-align: right;
            font-size: 10px;
            color: #475569;
        }

        .report-title-bar {
            text-align: center;
            margin-bottom: 16px;
            padding: 8px;
            background: #F1F5F9;
            border-radius: 6px;
        }
        .report-title-bar h2 {
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #1E293B;
        }

        /* Summary KPI Cards */
        .summary-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 18px;
        }
        .summary-card {
            flex: 1;
            padding: 10px 14px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
        }
        .summary-card span {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748B;
            display: block;
        }
        .summary-card strong {
            font-size: 14px;
            font-weight: 900;
            color: #0F172A;
        }

        /* Table */
        table.report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            margin-bottom: 24px;
        }
        table.report-table th {
            background: #0F172A;
            color: #FFFFFF;
            padding: 7px 10px;
            text-transform: uppercase;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-align: left;
        }
        table.report-table td {
            padding: 6px 10px;
            border-bottom: 1px solid #E2E8F0;
            color: #1E293B;
        }
        table.report-table tr:nth-child(even) td {
            background: #F8FAFC;
        }

        /* Signature block */
        .signature-block {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            padding-top: 10px;
            font-size: 9.5px;
            page-break-inside: avoid;
        }
        .signature-line {
            width: 180px;
            border-top: 1px solid #0F172A;
            padding-top: 4px;
            text-align: center;
            font-weight: bold;
        }

        @media print {
            body {
                background: #FFFFFF;
                padding: 0;
            }
            .screen-toolbar {
                display: none !important;
            }
            .report-page {
                box-shadow: none;
                border: none;
                padding: 10mm;
                max-width: 100% !important;
                width: 100% !important;
            }
            @page {
                size: A4 {{ $orientation }};
                margin: 8mm;
            }
        }
    </style>
</head>
<body>

    <!-- Screen Controls -->
    <div class="screen-toolbar">
        <div>
            <span style="font-weight: 800; font-size: 13px;">Document Print Preview</span>
            <div style="font-size: 11px; color: #64748B;">A4 {{ ucfirst($orientation) }} &bull; {{ count($rows) }} Records Formatted</div>
        </div>
        <div style="display: flex; gap: 8px;">
            <button onclick="window.close()" class="btn btn-secondary">Close</button>
            <button onclick="window.print()" class="btn btn-primary">
                <i data-lucide="printer" style="width: 14px; height: 14px;"></i>
                <span>Print Document</span>
            </button>
        </div>
    </div>

    <!-- Official Report Document Page -->
    <div class="report-page">
        <!-- Header -->
        <div class="report-header">
            <div>
                <h1 class="company-title">{{ $org->name ?? 'JEANS MANUFACTURING COMPANY LTD. (JMCL)' }}</h1>
                <p style="font-size: 10px; color: #475569; margin-top: 2px;">{{ $org->address ?? 'Mallik Tower, 3–14 Zoo Road, Dhaka 1216, Bangladesh' }}</p>
                <p style="font-size: 9.5px; color: #64748B;">Tel: {{ $org->phone ?? '+880 1700-000000' }} &bull; Tax VAT Reg: {{ $org->tax_number ?? 'TAX-BD-9948201' }}</p>
            </div>
            <div class="report-meta">
                <div>DATE: <strong>{{ now()->format('d M, Y H:i') }}</strong></div>
                <div>DOC NO: <strong style="font-family: 'JetBrains Mono', monospace;">REP-{{ strtoupper($reportType) }}-{{ date('Ymd') }}</strong></div>
                <div>PREPARED BY: <strong>{{ auth()->user()->name ?? 'System Admin' }}</strong></div>
            </div>
        </div>

        <div class="report-title-bar">
            <h2>{{ $title }}</h2>
        </div>

        @if(!empty($summary))
            <div class="summary-bar">
                @foreach($summary as $lbl => $val)
                    <div class="summary-card">
                        <span>{{ $lbl }}</span>
                        <strong>{{ $val }}</strong>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Data Table -->
        <table class="report-table">
            <thead>
                <tr>
                    @foreach($columns as $col)
                        <th>{{ $col }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        @foreach($row as $cell)
                            <td>{{ $cell }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($columns) }}" style="text-align: center; padding: 25px; color: #94A3B8; font-style: italic;">No records found for the selected reporting parameters.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Signatures -->
        <div class="signature-block">
            <div class="signature-line">
                PREPARED BY
                <div style="font-size: 8px; font-weight: normal; color: #64748B;">Store Inventory Incharge</div>
            </div>
            <div class="signature-line">
                VERIFIED BY
                <div style="font-size: 8px; font-weight: normal; color: #64748B;">Factory Accounts & Audit</div>
            </div>
            <div class="signature-line">
                APPROVED BY
                <div style="font-size: 8px; font-weight: normal; color: #64748B;">General Manager / Director</div>
            </div>
        </div>

        <div style="margin-top: 24px; text-align: center; font-size: 8px; color: #94A3B8; border-top: 1px solid #E2E8F0; padding-top: 6px;">
            JMCL Industrial ERP &bull; Official Computer-Generated Document &bull; Mallik Tower, 3–14 Zoo Road, Dhaka 1216, Bangladesh
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>
</body>
</html>
