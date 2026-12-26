<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>QC Inspection Certificate #{{ $inspection->inspection_no }}</title>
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
                Print Certificate
            </button>
            <button onclick="window.close()" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-xl text-xs font-bold">
                Close
            </button>
        </div>

        <!-- Document Header -->
        <div class="border-b-2 border-slate-900 pb-4 mb-6 flex justify-between items-start">
            <div>
                <h1 class="text-xl font-black text-slate-900 uppercase tracking-tight">JEANS MANUFACTURING COMPANY LTD. (JMCL)</h1>
                <p class="text-xs text-slate-500">Quality Assurance & Metrology Department</p>
                <p class="text-xs text-slate-500">{{ $org->address ?? 'Mallik Tower, 3–14 Zoo Road, Dhaka 1216, Bangladesh' }}</p>
            </div>
            <div class="text-right">
                <span class="inline-block px-3 py-1 bg-emerald-600 text-white text-xs font-bold uppercase rounded">Certificate of Inspection</span>
                <div class="mt-2 text-sm font-black font-mono text-slate-800">{{ $inspection->inspection_no }}</div>
                <div class="text-xs text-slate-500">Date: {{ $inspection->created_at->format('M d, Y') }}</div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 text-xs mb-6 bg-slate-50 p-4 rounded-xl border border-slate-100">
            <div>
                <span class="text-slate-400 font-bold uppercase">Product Name:</span>
                <p class="font-bold text-slate-800 text-sm">{{ $inspection->productionOrder?->product?->name ?? 'Commercial Unit' }}</p>
                <span class="text-slate-400 font-bold uppercase mt-2 block">Work Order Ref:</span>
                <p class="font-mono font-bold text-[#635BFF]">{{ $inspection->productionOrder?->order_no }}</p>
            </div>
            <div>
                <span class="text-slate-400 font-bold uppercase">Inspection Result:</span>
                <p class="font-black text-sm uppercase {{ $inspection->status === 'passed' ? 'text-emerald-600' : 'text-rose-600' }}">{{ $inspection->status }}</p>
                <span class="text-slate-400 font-bold uppercase mt-2 block">Certified By:</span>
                <p class="font-semibold text-slate-700">{{ $inspection->inspector?->name ?? 'Senior QC Inspector' }}</p>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4 text-center my-6">
            <div class="p-3 bg-slate-100 rounded-xl">
                <span class="text-[10px] font-bold text-slate-500 uppercase">Sample Inspected</span>
                <div class="text-lg font-black text-slate-900">{{ number_format($inspection->inspected_quantity) }}</div>
            </div>
            <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-200">
                <span class="text-[10px] font-bold text-emerald-700 uppercase">Passed Yield</span>
                <div class="text-lg font-black text-emerald-600">{{ number_format($inspection->passed_quantity) }}</div>
            </div>
            <div class="p-3 bg-rose-50 rounded-xl border border-rose-200">
                <span class="text-[10px] font-bold text-rose-700 uppercase">Rejected Defect</span>
                <div class="text-lg font-black text-rose-600">{{ number_format($inspection->rejected_quantity) }}</div>
            </div>
        </div>

        <div class="text-xs bg-slate-50 p-4 rounded-xl border border-slate-100 mb-8">
            <span class="text-slate-400 font-bold uppercase block mb-1">Remarks & Tolerances Verified:</span>
            <p class="text-slate-700 font-medium">{{ $inspection->remarks ?? 'All critical mechanical, dimensional and quality parameters adhere to JMCL Quality Standards.' }}</p>
        </div>

        <!-- Signatures Block -->
        <div class="grid grid-cols-2 gap-12 pt-12 mt-12 border-t border-slate-200 text-center text-xs">
            <div>
                <div class="border-t border-slate-400 pt-1 font-bold text-slate-700">Lead QA Inspector</div>
                <div class="text-[10px] text-slate-400">{{ $inspection->inspector?->name ?? 'Inspector' }}</div>
            </div>
            <div>
                <div class="border-t border-slate-400 pt-1 font-bold text-slate-700">Quality Assurance Manager</div>
                <div class="text-[10px] text-slate-400">Plant Quality Director</div>
            </div>
        </div>
    </div>
</body>
</html>
