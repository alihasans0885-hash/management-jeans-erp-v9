<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Store Requisition Slip #{{ $requisition->requisition_no }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 p-8 font-sans">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
        <div class="no-print flex justify-end mb-4 gap-2">
            <button onclick="window.print()" class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold shadow">
                Print Slip
            </button>
            <button onclick="window.close()" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-xl text-xs font-bold">
                Close
            </button>
        </div>

        <!-- Document Header -->
        <div class="border-b-2 border-slate-900 pb-4 mb-6 flex justify-between items-start">
            <div>
                <h1 class="text-xl font-black text-slate-900 uppercase tracking-tight">JEANS MANUFACTURING COMPANY LTD. (JMCL)</h1>
                <p class="text-xs text-slate-500">{{ $org->address ?? 'Mallik Tower, 3–14 Zoo Road, Dhaka 1216, Bangladesh' }}</p>
                <p class="text-xs text-slate-500">Phone: {{ $org->phone ?? '+880 1775743148' }} | Email: {{ $org->email ?? 'management@jmclbd.com' }}</p>
            </div>
            <div class="text-right">
                <span class="inline-block px-3 py-1 bg-slate-900 text-white text-xs font-bold uppercase rounded">Official Requisition Slip</span>
                <div class="mt-2 text-sm font-black font-mono text-slate-800">{{ $requisition->requisition_no }}</div>
                <div class="text-xs text-slate-500">Date: {{ $requisition->request_date->format('M d, Y') }}</div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 text-xs mb-6 bg-slate-50 p-4 rounded-xl border border-slate-100">
            <div>
                <span class="text-slate-400 font-bold uppercase">Requesting Department:</span>
                <p class="font-bold text-slate-800">{{ $requisition->department }}</p>
                <span class="text-slate-400 font-bold uppercase mt-2 block">Requester:</span>
                <p class="font-semibold text-slate-700">{{ $requisition->requester?->name ?? 'Staff' }}</p>
            </div>
            <div>
                <span class="text-slate-400 font-bold uppercase">Issuing Store:</span>
                <p class="font-bold text-slate-800">{{ $requisition->warehouse?->name ?? 'Central Store' }}</p>
                <span class="text-slate-400 font-bold uppercase mt-2 block">Priority / Purpose:</span>
                <p class="font-semibold text-slate-700 uppercase">{{ $requisition->priority }} - {{ $requisition->purpose ?? 'General Use' }}</p>
            </div>
        </div>

        <table class="w-full text-xs text-left border-collapse mb-8">
            <thead>
                <tr class="border-b border-slate-300 bg-slate-100 text-slate-600 font-bold">
                    <th class="py-2 px-3">SL</th>
                    <th class="py-2 px-3">Item Description</th>
                    <th class="py-2 px-3">SKU</th>
                    <th class="py-2 px-3 text-center">Req. Qty</th>
                    <th class="py-2 px-3 text-center">Approved Qty</th>
                    <th class="py-2 px-3 text-center">Unit</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($requisition->items as $idx => $item)
                    <tr>
                        <td class="py-2 px-3 font-mono">{{ $idx + 1 }}</td>
                        <td class="py-2 px-3 font-bold">{{ $item->product->name }}</td>
                        <td class="py-2 px-3 font-mono text-slate-500">{{ $item->product->sku }}</td>
                        <td class="py-2 px-3 text-center font-bold">{{ number_format($item->requested_quantity, 2) }}</td>
                        <td class="py-2 px-3 text-center font-bold text-slate-800">{{ number_format($item->approved_quantity, 2) }}</td>
                        <td class="py-2 px-3 text-center">{{ $item->unit }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Signatures Block -->
        <div class="grid grid-cols-3 gap-6 pt-12 mt-12 border-t border-slate-200 text-center text-xs">
            <div>
                <div class="border-t border-slate-400 pt-1 font-bold text-slate-700">Requested By</div>
                <div class="text-[10px] text-slate-400">{{ $requisition->requester?->name }}</div>
            </div>
            <div>
                <div class="border-t border-slate-400 pt-1 font-bold text-slate-700">Department Head / Approved By</div>
                <div class="text-[10px] text-slate-400">{{ $requisition->approver?->name ?? 'Authorized Signatory' }}</div>
            </div>
            <div>
                <div class="border-t border-slate-400 pt-1 font-bold text-slate-700">Store In-Charge / Issued By</div>
                <div class="text-[10px] text-slate-400">{{ $requisition->issuer?->name ?? 'Storekeeper' }}</div>
            </div>
        </div>
    </div>
</body>
</html>
