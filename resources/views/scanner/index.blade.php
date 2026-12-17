<x-app-layout>
    <x-slot name="title">Barcode Scanner Hub - Jeans Manufacturing ERP</x-slot>
    <x-slot name="headerTitle">Industrial Barcode & Box Scanning Operations</x-slot>

    <div x-data="{
        activeMode: 'receive',
        selectedWarehouse: '{{ $warehouses->first()->id ?? 1 }}',
        targetWarehouse: '',
        barcodeInput: '',
        scanItems: [],
        scanHistory: [],
        lastScanMessage: null,
        lastScanError: null,
        isCommitting: false,
        referenceNo: '',
        transactionNotes: '',
        cameraOpen: false,
        html5Qr: null,
        async toggleCamera() {
            if (this.cameraOpen) {
                if (this.html5Qr) {
                    try { await this.html5Qr.stop(); } catch {}
                }
                this.cameraOpen = false;
                return;
            }
            if (!window.Html5Qrcode) {
                this.lastScanError = 'Camera scanner library is loading or offline.';
                return;
            }
            this.cameraOpen = true;
            this.$nextTick(async () => {
                try {
                    this.html5Qr = new Html5Qrcode('camera-qr-reader');
                    await this.html5Qr.start(
                        { facingMode: 'environment' },
                        { fps: 10, qrbox: { width: 220, height: 140 } },
                        (decodedText) => {
                            this.barcodeInput = decodedText;
                            this.handleScan();
                            this.toggleCamera();
                        }
                    );
                } catch (err) {
                    this.lastScanError = 'Camera access denied or unavailable on this device.';
                    this.cameraOpen = false;
                }
            });
        },

        // Web Audio Scanner Beep
        playBeep(success = true) {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.type = success ? 'sine' : 'sawtooth';
                osc.frequency.value = success ? 880 : 220; // high beep for success, low buzz for error
                gain.gain.setValueAtTime(0.15, ctx.currentTime);
                osc.start();
                osc.stop(ctx.currentTime + (success ? 0.08 : 0.25));
            } catch (e) {
                // AudioContext fallback
            }
        },

        // Fast Scan Handler
        async handleScan() {
            const code = this.barcodeInput.trim();
            if (!code) return;

            this.lastScanMessage = null;
            this.lastScanError = null;

            try {
                const res = await fetch('{{ route('scanner.lookup') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=\'csrf-token\']').getAttribute('content')
                    },
                    body: JSON.stringify({
                        barcode: code,
                        mode: this.activeMode,
                        warehouse_id: this.selectedWarehouse
                    })
                });

                const data = await res.json();

                if (!res.ok || !data.success) {
                    this.playBeep(false);
                    this.lastScanError = data.message || 'Invalid Barcode. Record not found.';
                    this.barcodeInput = '';
                    this.$refs.barcodeField.focus();
                    return;
                }

                this.playBeep(true);

                // If scanned entity is a Box, expand box contents or add box
                if (data.entity_type === 'box') {
                    // Check duplicate box
                    const existingBox = this.scanItems.find(i => i.entity_type === 'box' && i.entity_id === data.id);
                    if (existingBox) {
                        this.lastScanError = `Box [${data.code}] is already in active transaction.`;
                        this.barcodeInput = '';
                        return;
                    }

                    this.scanItems.unshift({
                        entity_type: 'box',
                        entity_id: data.id,
                        code: data.code,
                        barcode: data.barcode,
                        name: data.name,
                        unit: 'Box (' + data.total_items + ' items)',
                        quantity: 1,
                        unit_cost: 0,
                        details: data.details,
                        contents: data.contents
                    });

                    this.lastScanMessage = `Scanned Box [${data.code}] containing ${data.total_items} accessories.`;
                } else if (data.entity_type === 'fabric_roll') {
                    // Check duplicate roll
                    const existingRoll = this.scanItems.find(i => i.entity_type === 'fabric_roll' && i.entity_id === data.id);
                    if (existingRoll) {
                        this.lastScanError = `Roll [${data.code}] is already in active transaction list.`;
                        this.barcodeInput = '';
                        return;
                    }

                    this.scanItems.unshift({
                        entity_type: 'fabric_roll',
                        entity_id: data.id,
                        code: data.code,
                        barcode: data.barcode,
                        name: data.name,
                        unit: 'Yards',
                        quantity: data.quantity, // remaining length
                        unit_cost: data.cost_price,
                        details: data.details
                    });

                    this.lastScanMessage = `Scanned Roll [${data.code}] | Shade: ${data.shade} | ${data.quantity} Yds`;
                } else {
                    // Product Master Item
                    const existing = this.scanItems.find(i => i.entity_type === 'product' && i.entity_id === data.id);
                    if (existing) {
                        existing.quantity += 1;
                        this.lastScanMessage = `Incremented [${data.name}] -> Qty: ${existing.quantity} ${data.unit}`;
                    } else {
                        this.scanItems.unshift({
                            entity_type: 'product',
                            entity_id: data.id,
                            code: data.code,
                            barcode: data.barcode,
                            name: data.name,
                            unit: data.unit,
                            quantity: 1,
                            unit_cost: data.cost_price,
                            details: data.details
                        });
                        this.lastScanMessage = `Scanned Item [${data.code}] - ${data.name}`;
                    }
                }

                // Add to scan history
                this.scanHistory.unshift({
                    time: new Date().toLocaleTimeString(),
                    code: code,
                    name: data.name
                });
                if (this.scanHistory.length > 20) this.scanHistory.pop();

            } catch (err) {
                this.playBeep(false);
                this.lastScanError = 'Network error during barcode lookup.';
            } finally {
                this.barcodeInput = '';
                this.$refs.barcodeField.focus();
            }
        },

        removeItem(index) {
            this.scanItems.splice(index, 1);
        },

        undoLastScan() {
            if (this.scanItems.length > 0) {
                const removed = this.scanItems.shift();
                this.lastScanMessage = `Undid scan for [${removed.name}]`;
            }
        },

        clearAll() {
            if (confirm('Clear all scanned items in active transaction?')) {
                this.scanItems = [];
                this.lastScanMessage = 'Active scan list cleared.';
                this.lastScanError = null;
            }
        },

        get totalQuantity() {
            return this.scanItems.reduce((sum, item) => sum + parseFloat(item.quantity || 0), 0);
        },

        async commitTransaction() {
            if (this.scanItems.length === 0) {
                alert('No scanned items to commit.');
                return;
            }

            if (this.activeMode === 'transfer' && !this.targetWarehouse) {
                alert('Please select a destination warehouse for transfer.');
                return;
            }

            if (!confirm(`Post ${this.scanItems.length} scanned entries under ${this.activeMode.toUpperCase()} mode?`)) {
                return;
            }

            this.isCommitting = true;
            this.lastScanError = null;

            try {
                const res = await fetch('{{ route('scanner.commit') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=\'csrf-token\']').getAttribute('content')
                    },
                    body: JSON.stringify({
                        mode: this.activeMode,
                        warehouse_id: this.selectedWarehouse,
                        target_warehouse_id: this.targetWarehouse || null,
                        reference_no: this.referenceNo,
                        notes: this.transactionNotes,
                        items: this.scanItems
                    })
                });

                const data = await res.json();

                if (!res.ok || !data.success) {
                    this.playBeep(false);
                    this.lastScanError = data.message || 'Failed to post transaction.';
                    return;
                }

                this.playBeep(true);
                alert(`SUCCESS: ${data.message}`);
                this.scanItems = [];
                this.referenceNo = '';
                this.transactionNotes = '';
                window.location.reload();
            } catch (err) {
                this.playBeep(false);
                this.lastScanError = 'System error occurred while committing stock.';
            } finally {
                this.isCommitting = false;
                this.$refs.barcodeField.focus();
            }
        }
    }">

        <!-- Top Header & Mode Tabs -->
        <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] mb-6">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#3478F6]">Industrial Scanner Console</span>
                    <h2 class="text-xl font-black text-[#1B2B45] mt-0.5 flex items-center gap-2">
                        <i data-lucide="scan-barcode" class="w-6 h-6 text-[#3478F6]"></i>
                        <span>Unified Barcode & Box Scanning Hub</span>
                    </h2>
                    <p class="text-xs text-[#738198] mt-1 font-medium">Auto-focus scanner interface optimized for USB laser guns, mobile cameras, and carton scanning.</p>
                </div>

                <div class="flex items-center gap-2.5">
                    <button type="button" @click="toggleCamera()"
                            :class="cameraOpen ? 'bg-rose-600 text-white' : 'bg-[#254B85] text-white'"
                            class="px-3.5 py-2 rounded-lg text-xs font-bold transition flex items-center gap-1.5 shadow-xs">
                        <i data-lucide="camera" class="w-4 h-4"></i>
                        <span x-text="cameraOpen ? 'Stop Camera' : 'Camera QR / Barcode Scan'"></span>
                    </button>
                    <a href="{{ route('barcodes.labels') }}" class="px-3.5 py-2 rounded-lg border border-[#E5EAF1] bg-[#F4F7FB] hover:bg-white text-[#1B2B45] text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                        <i data-lucide="printer" class="w-4 h-4 text-[#3478F6]"></i>
                        <span>Print Barcode Labels</span>
                    </a>
                </div>
            </div>

            <!-- Mobile Camera Viewfinder -->
            <div x-show="cameraOpen" x-cloak class="mt-4 p-4 rounded-xl bg-slate-900 text-white text-center">
                <p class="text-xs font-bold mb-2">Point camera at QR Code or Barcode</p>
                <div id="camera-qr-reader" class="max-w-sm mx-auto rounded-lg overflow-hidden bg-black"></div>
            </div>

            <!-- 8 Operational Mode Selector Tabs -->
            <div class="mt-4 pt-4 border-t border-[#E5EAF1] grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-2">
                <button type="button" @click="activeMode = 'receive'"
                        :class="activeMode === 'receive' ? 'bg-[#3478F6] text-white shadow-xs' : 'bg-[#F4F7FB] text-[#738198] hover:text-[#1B2B45]'"
                        class="px-2.5 py-2 rounded-lg text-xs font-bold transition text-center flex flex-col items-center gap-1">
                    <i data-lucide="arrow-down-to-dot" class="w-4 h-4"></i>
                    <span>Receive (GRN)</span>
                </button>

                <button type="button" @click="activeMode = 'issue'"
                        :class="activeMode === 'issue' ? 'bg-[#3478F6] text-white shadow-xs' : 'bg-[#F4F7FB] text-[#738198] hover:text-[#1B2B45]'"
                        class="px-2.5 py-2 rounded-lg text-xs font-bold transition text-center flex flex-col items-center gap-1">
                    <i data-lucide="arrow-up-from-dot" class="w-4 h-4"></i>
                    <span>Material Issue</span>
                </button>

                <button type="button" @click="activeMode = 'bom_issue'"
                        :class="activeMode === 'bom_issue' ? 'bg-[#3478F6] text-white shadow-xs' : 'bg-[#F4F7FB] text-[#738198] hover:text-[#1B2B45]'"
                        class="px-2.5 py-2 rounded-lg text-xs font-bold transition text-center flex flex-col items-center gap-1">
                    <i data-lucide="layers" class="w-4 h-4"></i>
                    <span>Production BOM</span>
                </button>

                <button type="button" @click="activeMode = 'transfer'"
                        :class="activeMode === 'transfer' ? 'bg-[#3478F6] text-white shadow-xs' : 'bg-[#F4F7FB] text-[#738198] hover:text-[#1B2B45]'"
                        class="px-2.5 py-2 rounded-lg text-xs font-bold transition text-center flex flex-col items-center gap-1">
                    <i data-lucide="arrow-left-right" class="w-4 h-4"></i>
                    <span>Store Transfer</span>
                </button>

                <button type="button" @click="activeMode = 'count'"
                        :class="activeMode === 'count' ? 'bg-[#3478F6] text-white shadow-xs' : 'bg-[#F4F7FB] text-[#738198] hover:text-[#1B2B45]'"
                        class="px-2.5 py-2 rounded-lg text-xs font-bold transition text-center flex flex-col items-center gap-1">
                    <i data-lucide="check-square" class="w-4 h-4"></i>
                    <span>Stock Audit</span>
                </button>

                <button type="button" @click="activeMode = 'return'"
                        :class="activeMode === 'return' ? 'bg-[#3478F6] text-white shadow-xs' : 'bg-[#F4F7FB] text-[#738198] hover:text-[#1B2B45]'"
                        class="px-2.5 py-2 rounded-lg text-xs font-bold transition text-center flex flex-col items-center gap-1">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    <span>Store Return</span>
                </button>

                <button type="button" @click="activeMode = 'receive'; $refs.barcodeField.focus()"
                        class="px-2.5 py-2 rounded-lg text-xs font-bold bg-[#F4F7FB] text-[#738198] hover:text-[#1B2B45] transition text-center flex flex-col items-center gap-1">
                    <i data-lucide="box" class="w-4 h-4 text-[#D97706]"></i>
                    <span>Box Scan</span>
                </button>

                <button type="button" @click="activeMode = 'issue'; $refs.barcodeField.focus()"
                        class="px-2.5 py-2 rounded-lg text-xs font-bold bg-[#F4F7FB] text-[#738198] hover:text-[#1B2B45] transition text-center flex flex-col items-center gap-1">
                    <i data-lucide="scroll" class="w-4 h-4 text-[#059669]"></i>
                    <span>Fabric Roll</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left 2 Cols: Active Scanner Input & Staged Items -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Barcode Input Card -->
                <div class="bg-white rounded-xl p-5 border-2 border-[#3478F6]/30 shadow-md">
                    <div class="flex flex-col sm:flex-row items-center gap-3">
                        <div class="relative flex-1 w-full">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#3478F6]">
                                <i data-lucide="scan" class="w-5 h-5 animate-pulse"></i>
                            </span>
                            <input type="text" x-ref="barcodeField" x-model="barcodeInput" @keydown.enter.prevent="handleScan()" autofocus
                                   placeholder="Scan item barcode, fabric roll ID, or box code (Enter to submit)..."
                                   class="w-full pl-11 pr-4 py-3 rounded-lg border-2 border-[#3478F6] text-sm font-mono font-bold text-[#1B2B45] bg-[#F4F7FB]/40 focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#3478F6]/20 transition">
                        </div>

                        <button type="button" @click="handleScan()"
                                class="w-full sm:w-auto px-6 py-3 rounded-lg bg-[#3478F6] hover:bg-blue-600 text-white font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 shadow-sm transition">
                            <i data-lucide="search" class="w-4 h-4"></i>
                            <span>Process Scan</span>
                        </button>
                    </div>

                    <!-- Scan Feedback Alerts -->
                    <div x-show="lastScanMessage" x-cloak class="mt-3 p-2.5 bg-emerald-50 border border-emerald-200 text-[#16A36A] rounded-lg text-xs font-bold flex items-center gap-2">
                        <i data-lucide="check-circle" class="w-4 h-4 shrink-0"></i>
                        <span x-text="lastScanMessage"></span>
                    </div>

                    <div x-show="lastScanError" x-cloak class="mt-3 p-2.5 bg-rose-50 border border-rose-200 text-[#E5484D] rounded-lg text-xs font-bold flex items-center gap-2">
                        <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0"></i>
                        <span x-text="lastScanError"></span>
                    </div>

                    <!-- Fast Action Bar for Scans -->
                    <div class="mt-3 pt-3 border-t border-[#E5EAF1] flex items-center justify-between text-xs text-[#738198]">
                        <div class="flex items-center gap-4">
                            <span>Ready: <strong class="text-[#16A36A]">Scanner Connected</strong></span>
                            <span>Active Mode: <strong class="text-[#3478F6] uppercase" x-text="activeMode"></strong></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="undoLastScan()" class="text-[#738198] hover:text-[#1B2B45] font-bold flex items-center gap-1">
                                <i data-lucide="undo" class="w-3.5 h-3.5"></i>
                                <span>Undo</span>
                            </button>
                            <span class="text-slate-300">|</span>
                            <button type="button" @click="clearAll()" class="text-[#E5484D] hover:underline font-bold">
                                Clear All
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Staged Scanned Items Table -->
                <div class="bg-white rounded-xl border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] overflow-hidden">
                    <div class="p-4 border-b border-[#E5EAF1] bg-[#F4F7FB]/50 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-[#1B2B45]">Active Transaction Staging List</h3>
                            <p class="text-[11px] text-[#738198]">Items scanned in this session. Inventory will not be updated until committed.</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-[#3478F6] border border-blue-200">
                            <span x-text="scanItems.length"></span> Items | Qty: <span x-text="totalQuantity"></span>
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-[#F4F7FB]/70 border-b border-[#E5EAF1] text-[11px] uppercase tracking-wider text-[#738198] font-bold">
                                    <th class="py-3 px-4">Entity / Code</th>
                                    <th class="py-3 px-4">Description / Specs</th>
                                    <th class="py-3 px-4 text-center">Unit</th>
                                    <th class="py-3 px-4 text-center">Scanned Qty</th>
                                    <th class="py-3 px-4 text-right">Est. Value</th>
                                    <th class="py-3 px-4 text-center">Remove</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E5EAF1] text-[#1B2B45]">
                                <template x-for="(item, index) in scanItems" :key="index">
                                    <tr class="hover:bg-[#F4F7FB]/50 transition">
                                        <td class="py-3 px-4">
                                            <span class="font-mono font-bold text-[#3478F6]" x-text="item.code"></span>
                                            <span class="block text-[10px] font-bold uppercase text-[#738198]" x-text="item.entity_type.replace('_', ' ')"></span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="font-bold text-[#1B2B45]" x-text="item.name"></div>
                                            <div class="text-[11px] text-[#738198]" x-text="item.details"></div>
                                        </td>
                                        <td class="py-3 px-4 text-center font-semibold text-[#738198]" x-text="item.unit"></td>
                                        <td class="py-3 px-4 text-center">
                                            <input type="number" step="0.01" min="0.01" x-model.number="item.quantity"
                                                   class="w-20 py-1 px-2 rounded border border-[#E5EAF1] text-xs font-bold text-center bg-white text-[#1B2B45] focus:ring-1 focus:ring-[#3478F6]">
                                        </td>
                                        <td class="py-3 px-4 text-right font-bold text-[#1B2B45]">
                                            <span x-text="currencySymbol">$</span><span x-text="(item.quantity * item.unit_cost).toFixed(2)"></span>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <button type="button" @click="removeItem(index)" class="p-1 rounded text-[#E5484D] hover:bg-rose-50 transition">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>

                                <tr x-show="scanItems.length === 0">
                                    <td colspan="6" class="py-12 text-center text-[#738198]">
                                        <i data-lucide="scan-line" class="w-10 h-10 mx-auto mb-2 text-[#738198]/40 animate-pulse"></i>
                                        <p class="text-sm font-bold text-[#1B2B45]">No items scanned yet.</p>
                                        <p class="text-xs text-[#738198] mt-1">Scan an item barcode, fabric roll, or box barcode above to begin.</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right 1 Col: Transaction Configuration & Commit -->
            <div class="space-y-6">
                <div class="bg-white rounded-xl p-5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] space-y-4">
                    <h3 class="text-sm font-bold text-[#1B2B45] pb-2 border-b border-[#E5EAF1] flex items-center gap-2">
                        <i data-lucide="sliders" class="w-4 h-4 text-[#3478F6]"></i>
                        <span>Transaction Parameters</span>
                    </h3>

                    <div>
                        <label class="block text-xs font-bold text-[#1B2B45] mb-1">Source / Target Warehouse *</label>
                        <select x-model="selectedWarehouse" class="w-full py-2 px-3 rounded-lg border border-[#E5EAF1] bg-[#F4F7FB]/50 text-xs font-bold text-[#1B2B45]">
                            @foreach($warehouses as $wh)
                                <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div x-show="activeMode === 'transfer'">
                        <label class="block text-xs font-bold text-[#1B2B45] mb-1">Destination Warehouse *</label>
                        <select x-model="targetWarehouse" class="w-full py-2 px-3 rounded-lg border border-[#E5EAF1] bg-[#F4F7FB]/50 text-xs font-bold text-[#1B2B45]">
                            <option value="">Select Destination</option>
                            @foreach($warehouses as $wh)
                                <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#1B2B45] mb-1">Reference Number (Optional)</label>
                        <input type="text" x-model="referenceNo" placeholder="Auto-generated if empty..."
                               class="w-full py-2 px-3 rounded-lg border border-[#E5EAF1] bg-[#F4F7FB]/50 text-xs text-[#1B2B45]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#1B2B45] mb-1">Audit Notes / Challan Ref</label>
                        <textarea x-model="transactionNotes" rows="2" placeholder="e.g. Received from Supplier X, PO #12, Batch QC Passed..."
                                  class="w-full py-2 px-3 rounded-lg border border-[#E5EAF1] bg-[#F4F7FB]/50 text-xs text-[#1B2B45]"></textarea>
                    </div>

                    <div class="pt-2">
                        <button type="button" @click="commitTransaction()" :disabled="scanItems.length === 0 || isCommitting"
                                class="w-full py-3 rounded-lg bg-[#16A36A] hover:bg-emerald-700 disabled:opacity-50 text-white font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 shadow-sm transition">
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                            <span x-text="isCommitting ? 'Posting to Ledger...' : 'Commit & Update Stock'"></span>
                        </button>
                    </div>
                </div>

                <!-- Recent Scan Feed -->
                <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)]">
                    <h4 class="text-xs font-bold text-[#1B2B45] uppercase tracking-wider text-[#738198] mb-3">Recent Scan Stream</h4>
                    <div class="space-y-2 max-h-56 overflow-y-auto text-xs">
                        <template x-for="(h, idx) in scanHistory" :key="idx">
                            <div class="p-2 rounded-lg bg-[#F4F7FB] border border-[#E5EAF1] flex items-center justify-between">
                                <div>
                                    <span class="font-mono font-bold text-[#3478F6]" x-text="h.code"></span>
                                    <p class="text-[10px] text-[#738198] truncate max-w-[160px]" x-text="h.name"></p>
                                </div>
                                <span class="text-[10px] text-[#738198] font-mono" x-text="h.time"></span>
                            </div>
                        </template>
                        <div x-show="scanHistory.length === 0" class="text-center py-4 text-xs text-[#738198]">
                            No scans in current session.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
</x-app-layout>
