<x-app-layout>
    <x-slot name="title">Barcode Label Generator - Jeans Manufacturing</x-slot>
    <x-slot name="headerTitle">Industrial Barcode & Carton Label Designer</x-slot>

    <div class="max-w-5xl mx-auto space-y-6" x-data="{
        targetType: 'product',
        selectedSize: '70x50',
        codeFormat: 'both',
        copies: 12,
        previewBarcode: '{{ $products->first()?->barcode ?: ($products->first()?->sku ?? '890124001001') }}',
        previewTitle: '{{ addslashes($products->first()?->name ?? '12.5 oz Ring Spun Stretch Denim') }}',
        previewCode: '{{ $products->first()?->sku ?? 'FAB-DNM-STR-125' }}',
        previewDetails: 'Color: {{ $products->first()?->color ?? 'Standard' }} | Size: {{ $products->first()?->size ?? 'N/A' }}',
        init() {
            this.$nextTick(() => this.renderLiveCodes());
            this.$watch('codeFormat', () => this.$nextTick(() => this.renderLiveCodes()));
        },
        switchType(type) {
            this.targetType = type;
            this.$nextTick(() => {
                const sel = this.$el.querySelector('select[name=target_id]:not([disabled])');
                if (sel) this.updatePreview(sel);
            });
        },
        updatePreview(selectEl) {
            const opt = selectEl.options[selectEl.selectedIndex];
            if (opt) {
                this.previewBarcode = opt.dataset.barcode || '890124001001';
                this.previewTitle = opt.dataset.title || 'Item Label';
                this.previewCode = opt.dataset.code || 'SKU-001';
                this.previewDetails = opt.dataset.details || '';
                this.$nextTick(() => this.renderLiveCodes());
            }
        },
        renderLiveCodes() {
            const qrBox = document.getElementById('live-qr-preview');
            if (qrBox && window.QRCode) {
                qrBox.innerHTML = '';
                new QRCode(qrBox, { text: this.previewBarcode, width: 76, height: 76, correctLevel: QRCode.CorrectLevel.M });
            }
            const bcEl = document.getElementById('live-barcode-preview');
            if (bcEl && window.JsBarcode) {
                try {
                    JsBarcode(bcEl, this.previewBarcode, { format: 'CODE128', width: 1.5, height: 38, displayValue: false, margin: 2, lineColor: '#172A4A' });
                } catch (e) {}
            }
        }
    }">

        <!-- Header Card -->
        <div class="bg-white rounded-xl p-5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#3478F6]">Thermal & Laser Printing</span>
                <h2 class="text-xl font-black text-[#1B2B45] mt-0.5">Garment Barcode & Box Label Studio</h2>
                <p class="text-xs text-[#738198] mt-1">Generate compliant Code 128 and 2D barcodes for raw denim rolls, accessories boxes, and export cartons.</p>
            </div>
            <a href="{{ route('scanner.index') }}" class="px-3.5 py-2 rounded-lg bg-[#F4F7FB] border border-[#E5EAF1] hover:bg-white text-xs font-bold text-[#1B2B45] flex items-center gap-1.5 transition shadow-2xs">
                <i data-lucide="scan-barcode" class="w-4 h-4 text-[#3478F6]"></i>
                <span>Open Scanner Console</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left: Configuration Form -->
            <div class="bg-white rounded-xl p-6 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)]">
                <form action="{{ route('barcodes.print') }}" method="GET" target="_blank" class="space-y-4 text-xs">
                    <div>
                        <label class="block font-bold text-[#1B2B45] mb-1">Target Entity Type</label>
                        <div class="grid grid-cols-3 gap-2">
                            <button type="button" @click="switchType('product')"
                                    :class="targetType === 'product' ? 'erp-btn-indigo' : 'bg-[#F4F7FB] text-[#738198]'"
                                    class="py-2 rounded-lg font-bold text-center border border-[#E5EAF1] transition">
                                Item / Trims
                            </button>
                            <button type="button" @click="switchType('fabric_roll')"
                                    :class="targetType === 'fabric_roll' ? 'erp-btn-indigo' : 'bg-[#F4F7FB] text-[#738198]'"
                                    class="py-2 rounded-lg font-bold text-center border border-[#E5EAF1] transition">
                                Fabric Roll
                            </button>
                            <button type="button" @click="switchType('box')"
                                    :class="targetType === 'box' ? 'erp-btn-indigo' : 'bg-[#F4F7FB] text-[#738198]'"
                                    class="py-2 rounded-lg font-bold text-center border border-[#E5EAF1] transition">
                                Box / Carton
                            </button>
                        </div>
                        <input type="hidden" name="target_type" :value="targetType">
                    </div>

                    <!-- Target Selector: Product -->
                    <div x-show="targetType === 'product'">
                        <label class="block font-bold text-[#1B2B45] mb-1">Select Jeans Accessory / Item *</label>
                        <select name="target_id" @change="updatePreview($el)" class="w-full py-2 px-3 rounded-lg border border-[#E5EAF1] bg-[#F4F7FB]/50 text-xs text-[#1B2B45]">
                            @foreach($products as $p)
                                <option value="{{ $p->id }}" data-barcode="{{ $p->barcode ?: $p->sku }}" data-title="{{ $p->name }}" data-code="{{ $p->sku }}" data-details="Color: {{ $p->color ?? 'Standard' }} | Size: {{ $p->size ?? 'N/A' }}">
                                    {{ $p->name }} ({{ $p->sku }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Target Selector: Fabric Roll -->
                    <div x-show="targetType === 'fabric_roll'" x-cloak>
                        <label class="block font-bold text-[#1B2B45] mb-1">Select Fabric Roll *</label>
                        <select name="target_id" @change="updatePreview($el)" :disabled="targetType !== 'fabric_roll'" class="w-full py-2 px-3 rounded-lg border border-[#E5EAF1] bg-[#F4F7FB]/50 text-xs text-[#1B2B45]">
                            @foreach($fabricRolls as $roll)
                                <option value="{{ $roll->id }}" data-barcode="{{ $roll->barcode }}" data-title="{{ $roll->fabric_name }}" data-code="{{ $roll->roll_no }}" data-details="Shade: {{ $roll->shade }} | Lot: {{ $roll->lot_number }} | {{ $roll->remaining_length }} Yds">
                                    Roll #{{ $roll->roll_no }} - {{ $roll->fabric_name }} ({{ $roll->shade }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Target Selector: Box -->
                    <div x-show="targetType === 'box'" x-cloak>
                        <label class="block font-bold text-[#1B2B45] mb-1">Select Box / Carton *</label>
                        <select name="target_id" @change="updatePreview($el)" :disabled="targetType !== 'box'" class="w-full py-2 px-3 rounded-lg border border-[#E5EAF1] bg-[#F4F7FB]/50 text-xs text-[#1B2B45]">
                            @foreach($boxes as $box)
                                <option value="{{ $box->id }}" data-barcode="{{ $box->barcode }}" data-title="{{ $box->box_name }}" data-code="{{ $box->box_code }}" data-details="Type: {{ $box->box_type }} | Items: {{ $box->total_items }}">
                                    Box #{{ $box->box_code }} - {{ $box->box_name }} ({{ $box->total_quantity }} pcs)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Standard Label Sizes -->
                    <div>
                        <label class="block font-bold text-[#1B2B45] mb-1">Standard Label Dimensions</label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="p-2 rounded-lg border border-[#E5EAF1] flex items-center gap-2 cursor-pointer bg-[#F4F7FB]/50 hover:bg-white transition"
                                   :class="selectedSize === '50x25' ? 'border-[#3478F6] ring-1 ring-[#3478F6]' : ''">
                                <input type="radio" name="size" value="50x25" x-model="selectedSize" class="text-[#3478F6]">
                                <div>
                                    <div class="font-bold text-[#1B2B45]">50 × 25 mm</div>
                                    <div class="text-[10px] text-[#738198]">Button & Rivet Label</div>
                                </div>
                            </label>

                            <label class="p-2 rounded-lg border border-[#E5EAF1] flex items-center gap-2 cursor-pointer bg-[#F4F7FB]/50 hover:bg-white transition"
                                   :class="selectedSize === '50x30' ? 'border-[#3478F6] ring-1 ring-[#3478F6]' : ''">
                                <input type="radio" name="size" value="50x30" x-model="selectedSize" class="text-[#3478F6]">
                                <div>
                                    <div class="font-bold text-[#1B2B45]">50 × 30 mm</div>
                                    <div class="text-[10px] text-[#738198]">Standard Trims Label</div>
                                </div>
                            </label>

                            <label class="p-2 rounded-lg border border-[#E5EAF1] flex items-center gap-2 cursor-pointer bg-[#F4F7FB]/50 hover:bg-white transition"
                                   :class="selectedSize === '70x50' ? 'border-[#3478F6] ring-1 ring-[#3478F6]' : ''">
                                <input type="radio" name="size" value="70x50" x-model="selectedSize" class="text-[#3478F6]">
                                <div>
                                    <div class="font-bold text-[#1B2B45]">70 × 50 mm</div>
                                    <div class="text-[10px] text-[#738198]">Roll & Carton Label</div>
                                </div>
                            </label>

                            <label class="p-2 rounded-lg border border-[#E5EAF1] flex items-center gap-2 cursor-pointer bg-[#F4F7FB]/50 hover:bg-white transition"
                                   :class="selectedSize === '100x75' ? 'border-[#3478F6] ring-1 ring-[#3478F6]' : ''">
                                <input type="radio" name="size" value="100x75" x-model="selectedSize" class="text-[#3478F6]">
                                <div>
                                    <div class="font-bold text-[#1B2B45]">100 × 75 mm</div>
                                    <div class="text-[10px] text-[#738198]">Export Master Carton</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-[#1B2B45] mb-1">Code Format (Auto-Generated)</label>
                        <div class="grid grid-cols-3 gap-2">
                            <button type="button" @click="codeFormat = 'both'"
                                    :class="codeFormat === 'both' ? 'erp-btn-indigo' : 'bg-[#F4F7FB] text-[#738198]'"
                                    class="py-2 rounded-lg font-bold text-center border border-[#E5EAF1] transition">
                                QR + Barcode
                            </button>
                            <button type="button" @click="codeFormat = 'qr'"
                                    :class="codeFormat === 'qr' ? 'erp-btn-indigo' : 'bg-[#F4F7FB] text-[#738198]'"
                                    class="py-2 rounded-lg font-bold text-center border border-[#E5EAF1] transition">
                                QR Code Only
                            </button>
                            <button type="button" @click="codeFormat = 'barcode'"
                                    :class="codeFormat === 'barcode' ? 'erp-btn-indigo' : 'bg-[#F4F7FB] text-[#738198]'"
                                    class="py-2 rounded-lg font-bold text-center border border-[#E5EAF1] transition">
                                Code 128 Only
                            </button>
                        </div>
                        <input type="hidden" name="format" :value="codeFormat">
                    </div>

                    <div>
                        <label class="block font-bold text-[#1B2B45] mb-1">Number of Labels to Print</label>
                        <input type="number" name="copies" min="1" max="200" x-model.number="copies" required
                               class="w-full py-2 px-3 rounded-lg border border-[#E5EAF1] bg-[#F4F7FB]/50 text-xs font-bold text-[#1B2B45]">
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-2.5 rounded-lg bg-[#3478F6] hover:bg-blue-600 text-white font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 shadow-xs transition">
                            <i data-lucide="printer" class="w-4 h-4"></i>
                            <span>Generate & Print Labels</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right: Interactive Live Label Preview -->
            <div class="bg-white rounded-xl p-6 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex flex-col justify-between">
                <div>
                    <h3 class="text-xs font-bold text-[#1B2B45] uppercase tracking-wider text-[#738198] mb-3 flex items-center gap-2">
                        <i data-lucide="eye" class="w-4 h-4 text-[#3478F6]"></i>
                        <span>Live Label Preview Card</span>
                    </h3>

                    <!-- Simulated Label Container -->
                    <div class="mx-auto bg-white border-2 border-dashed border-slate-300 rounded-lg p-4 shadow-sm"
                         :style="{ width: selectedSize === '100x75' ? '300px' : (selectedSize === '70x50' ? '250px' : '220px') }">
                        <div class="border-b border-slate-200 pb-1.5 mb-2 text-center">
                            <p class="text-[10px] font-black tracking-wider text-slate-800 uppercase">JEANS MANUFACTURING COMPANY LTD.</p>
                            <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest" x-text="targetType.toUpperCase() + ' LABEL'"></p>
                        </div>

                        <div class="space-y-1 text-left">
                            <div class="font-black text-xs text-slate-900 truncate" x-text="previewTitle"></div>
                            <div class="flex items-center justify-between font-mono text-[10px]">
                                <span class="text-slate-500">CODE:</span>
                                <span class="font-bold text-slate-900" x-text="previewCode"></span>
                            </div>
                            <div class="text-[9px] text-slate-600" x-text="previewDetails"></div>
                        </div>

                        <!-- Live Auto-Generated QR & Code 128 Barcode -->
                        <div class="mt-3 pt-2 border-t border-slate-100 text-center space-y-2">
                            <div class="flex items-center justify-center gap-3">
                                <div x-show="codeFormat === 'both' || codeFormat === 'qr'" id="live-qr-preview" class="p-1 bg-white border border-slate-200 rounded inline-flex items-center justify-center"></div>
                                <div x-show="codeFormat === 'both' || codeFormat === 'barcode'" class="flex-1 min-w-0">
                                    <svg id="live-barcode-preview" class="w-full max-h-11 mx-auto"></svg>
                                </div>
                            </div>
                            <span class="block font-mono text-[10px] font-bold text-slate-700" x-text="previewBarcode"></span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 p-3 rounded-lg bg-[#F4F7FB] border border-[#E5EAF1] text-[11px] text-[#738198]">
                    <i data-lucide="info" class="w-3.5 h-3.5 inline mr-1 text-[#3478F6]"></i>
                    Labels format directly to standard Zebra, Honeywell, and Brother thermal roll printers without margin distortion.
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
</x-app-layout>
