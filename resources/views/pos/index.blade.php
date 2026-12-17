<x-app-layout>
    <x-slot name="title">Point of Sale (POS) Terminal</x-slot>
    <x-slot name="headerTitle">High-Speed POS Cashier Terminal</x-slot>

    <div x-data="{
        searchQuery: '',
        selectedCategory: 'all',
        selectedWarehouse: {{ $defaultWarehouse->id ?? 1 }},
        selectedCustomer: {{ $customers->first()->id ?? 1 }},
        cart: [],
        discount: 0,
        taxPercent: 5,
        paidAmount: 0,
        paymentMethod: 'cash',
        notes: '',
        isSubmitting: false,
        completedSale: null,
        showReceiptModal: false,

        products: {{ json_encode($products) }},
        categories: {{ json_encode($categories) }},

        get filteredProducts() {
            let list = this.products;
            if (this.selectedCategory !== 'all') {
                list = list.filter(p => p.category_id == this.selectedCategory);
            }
            if (this.searchQuery.trim() !== '') {
                const q = this.searchQuery.toLowerCase();
                list = list.filter(p =>
                    p.name.toLowerCase().includes(q) ||
                    p.sku.toLowerCase().includes(q) ||
                    (p.barcode && p.barcode.toLowerCase().includes(q))
                );
            }
            return list;
        },

        addToCart(product) {
            const existing = this.cart.find(item => item.product_id === product.id);
            if (existing) {
                existing.quantity += 1;
            } else {
                this.cart.push({
                    product_id: product.id,
                    name: product.name,
                    sku: product.sku,
                    unit_price: parseFloat(product.selling_price),
                    quantity: 1,
                    unit: product.unit
                });
            }
            this.recalculatePaid();
            showToast('Added ' + product.name + ' to cart', 'info');
        },

        updateQuantity(index, delta) {
            const item = this.cart[index];
            if (!item) return;
            item.quantity += delta;
            if (item.quantity <= 0) {
                this.cart.splice(index, 1);
            }
            this.recalculatePaid();
        },

        removeFromCart(index) {
            this.cart.splice(index, 1);
            this.recalculatePaid();
        },

        clearCart() {
            if (confirm('Are you sure you want to clear the active cart?')) {
                this.cart = [];
                this.discount = 0;
                this.paidAmount = 0;
            }
        },

        get subtotal() {
            return this.cart.reduce((sum, item) => sum + (item.quantity * item.unit_price), 0);
        },

        get taxAmount() {
            const taxable = Math.max(0, this.subtotal - this.discount);
            return (taxable * (this.taxPercent / 100));
        },

        get grandTotal() {
            return Math.max(0, (this.subtotal - this.discount) + this.taxAmount);
        },

        get changeDue() {
            return Math.max(0, this.paidAmount - this.grandTotal);
        },

        get balanceRemaining() {
            return Math.max(0, this.grandTotal - this.paidAmount);
        },

        recalculatePaid() {
            this.paidAmount = Math.round(this.grandTotal * 100) / 100;
        },

        async submitSale() {
            if (this.cart.length === 0) {
                showToast('Cart is empty. Select items to proceed.', 'error');
                return;
            }

            this.isSubmitting = true;

            try {
                const response = await fetch('{{ route('pos.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=\'csrf-token\']').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        customer_id: this.selectedCustomer,
                        warehouse_id: this.selectedWarehouse,
                        items: this.cart,
                        discount_amount: this.discount,
                        tax_percent: this.taxPercent,
                        paid_amount: this.paidAmount,
                        payment_method: this.paymentMethod,
                        notes: this.notes
                    })
                });

                const result = await response.json();

                if (result.success) {
                    this.completedSale = result.sale;
                    this.showReceiptModal = true;
                    this.cart = [];
                    this.discount = 0;
                    this.notes = '';
                    showToast('Sale #' + result.sale.invoice_no + ' fulfilled successfully!', 'success');
                } else {
                    showToast(result.message || 'Error completing sale', 'error');
                }
            } catch (err) {
                showToast('Network error processing POS sale.', 'error');
            } finally {
                this.isSubmitting = false;
            }
        },

        printReceipt() {
            const printContent = document.getElementById('printableReceiptArea').innerHTML;
            const originalContent = document.body.innerHTML;
            document.body.innerHTML = printContent;
            window.print();
            document.body.innerHTML = originalContent;
            window.location.reload();
        }
    }"
    class="flex flex-col lg:flex-row gap-6 h-[calc(100vh-8.5rem)]">

        <!-- ================= LEFT AREA: PRODUCT CATALOG & SCANNER (8 COLS) ================= -->
        <div class="flex-1 flex flex-col bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-[#E5EAF2] min-w-0">

            <!-- Search, Barcode & Category Filters -->
            <div class="flex flex-col sm:flex-row items-center gap-3 mb-4">
                <!-- Barcode & Text Search -->
                <div class="relative flex-1 w-full">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="scan-barcode" class="w-5 h-5 text-[#635BFF]"></i>
                    </span>
                    <input type="text"
                           x-model="searchQuery"
                           placeholder="Scan barcode or search by product name, SKU..."
                           class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#635BFF] focus:border-[#635BFF] bg-slate-50/50 hover:bg-white transition text-slate-900"
                           @keydown.enter.prevent="if(filteredProducts.length === 1) { addToCart(filteredProducts[0]); searchQuery = ''; }">
                </div>

                <!-- Warehouse Selection -->
                <div class="w-full sm:w-56 shrink-0">
                    <select x-model="selectedWarehouse"
                            class="w-full py-2.5 px-3 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#635BFF] bg-slate-50 text-slate-800">
                        @foreach ($warehouses as $wh)
                            <option value="{{ $wh->id }}">{{ $wh->name }} ({{ $wh->code }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Category Pills -->
            <div class="flex items-center gap-2 overflow-x-auto pb-2 mb-3 sidebar-scroll">
                <button type="button"
                        @click="selectedCategory = 'all'"
                        :class="selectedCategory === 'all' ? 'bg-[#635BFF] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-3 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition">
                    All Categories ({{ $products->count() }})
                </button>
                @foreach ($categories as $cat)
                    <button type="button"
                            @click="selectedCategory = {{ $cat->id }}"
                            :class="selectedCategory == {{ $cat->id }} ? 'bg-[#635BFF] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                            class="px-3 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full" style="background-color: {{ $cat->color }}"></span>
                        <span>{{ $cat->name }}</span>
                    </button>
                @endforeach
            </div>

            <!-- Products Grid -->
            <div class="flex-1 overflow-y-auto pr-1">
                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3">
                    <template x-for="product in filteredProducts" :key="product.id">
                        <div @click="addToCart(product)"
                             class="group cursor-pointer rounded-xl border border-slate-200 p-3 bg-white hover:border-[#635BFF] hover:shadow-md transition flex flex-col justify-between select-none relative">
                            <div>
                                <div class="flex items-start justify-between gap-1 mb-2">
                                    <span class="text-[10px] font-mono text-slate-400 truncate" x-text="product.sku"></span>
                                    <span class="text-[10px] font-semibold px-1.5 py-0.2 rounded"
                                          :class="product.available_stock > 5 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'"
                                          x-text="product.available_stock + ' ' + product.unit"></span>
                                </div>
                                <h4 class="text-xs font-bold text-slate-800 group-hover:text-[#635BFF] line-clamp-2 leading-tight" x-text="product.name"></h4>
                            </div>

                            <div class="mt-3 pt-2 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-sm font-black text-slate-900">
                                    <span x-text="currencySymbol">$</span><span x-text="parseFloat(product.selling_price).toFixed(2)"></span>
                                </span>
                                <span class="w-7 h-7 rounded-lg bg-purple-50 group-hover:bg-[#635BFF] text-[#635BFF] group-hover:text-white flex items-center justify-center transition">
                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                </span>
                            </div>
                        </div>
                    </template>
                </div>

                <div x-show="filteredProducts.length === 0" class="py-16 text-center text-slate-400 text-xs">
                    <i data-lucide="search-x" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                    <p class="font-semibold text-slate-600">No products match your search.</p>
                    <p class="text-[11px] mt-0.5">Try a different SKU, barcode or clear the category filter.</p>
                </div>
            </div>

        </div>

        <!-- ================= RIGHT AREA: CART, BILLING & CHECKOUT (4 COLS) ================= -->
        <div class="w-full lg:w-96 flex flex-col bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-[#E5EAF2] shrink-0">

            <!-- Customer Selector Header -->
            <div class="pb-3 border-b border-slate-100 mb-3">
                <div class="flex items-center justify-between mb-1.5">
                    <label class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Select Customer</label>
                    <a href="{{ route('customers.create') }}" target="_blank" class="text-[11px] text-[#635BFF] font-semibold hover:underline">+ New Client</a>
                </div>
                <select x-model="selectedCustomer"
                        class="w-full py-2 px-3 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#635BFF] bg-slate-50 text-slate-800">
                    @foreach ($customers as $c)
                        <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->company_name ?? 'Retail' }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Cart Items Container -->
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-slate-800">Active Order (<span x-text="cart.length"></span> items)</span>
                <button type="button" @click="clearCart()" x-show="cart.length > 0" class="text-[11px] text-red-500 hover:underline">Clear</button>
            </div>

            <div class="flex-1 overflow-y-auto space-y-2 pr-1 min-h-[160px] max-h-[260px] lg:max-h-none">
                <template x-for="(item, idx) in cart" :key="item.product_id">
                    <div class="p-2.5 rounded-xl border border-slate-200/80 bg-slate-50/50 flex items-center justify-between gap-2">
                        <div class="min-w-0 flex-1">
                            <h5 class="text-xs font-bold text-slate-900 truncate" x-text="item.name"></h5>
                            <span class="text-[10px] font-mono text-slate-500">
                                <span x-text="currencySymbol">$</span><span x-text="item.unit_price.toFixed(2)"></span> each
                            </span>
                        </div>

                        <!-- Stepper -->
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" @click="updateQuantity(idx, -1)"
                                    class="w-6 h-6 rounded bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 flex items-center justify-center font-bold text-xs">-</button>
                            <span class="text-xs font-bold w-5 text-center" x-text="item.quantity"></span>
                            <button type="button" @click="updateQuantity(idx, 1)"
                                    class="w-6 h-6 rounded bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 flex items-center justify-center font-bold text-xs">+</button>
                        </div>

                        <div class="text-right shrink-0 w-16">
                            <span class="text-xs font-black text-slate-900 block">
                                <span x-text="currencySymbol">$</span><span x-text="(item.quantity * item.unit_price).toFixed(2)"></span>
                            </span>
                            <button type="button" @click="removeFromCart(idx)" class="text-[10px] text-red-500 hover:underline">Remove</button>
                        </div>
                    </div>
                </template>

                <div x-show="cart.length === 0" class="py-12 text-center text-slate-400 text-xs">
                    <i data-lucide="shopping-cart" class="w-8 h-8 mx-auto text-slate-200 mb-2"></i>
                    <span>Your cart is empty. Scan barcode or click any product to begin.</span>
                </div>
            </div>

            <!-- Billing Calculations -->
            <div class="pt-3 border-t border-slate-100 space-y-2 text-xs mt-3">
                <div class="flex items-center justify-between text-slate-600">
                    <span>Subtotal</span>
                    <span class="font-bold text-slate-800"><span x-text="currencySymbol">$</span><span x-text="subtotal.toFixed(2)"></span></span>
                </div>

                <div class="flex items-center justify-between text-slate-600">
                    <span class="flex items-center gap-1">
                        <span>Discount</span>
                        <input type="number" x-model.number="discount" @input="recalculatePaid()"
                               class="w-16 py-0.5 px-1.5 border border-slate-200 rounded text-[11px] text-right font-mono" min="0">
                    </span>
                    <span class="font-semibold text-rose-600">-<span x-text="currencySymbol">$</span><span x-text="Number(discount || 0).toFixed(2)"></span></span>
                </div>

                <div class="flex items-center justify-between text-slate-600">
                    <span>Sales Tax (5%)</span>
                    <span class="font-bold text-slate-800">+<span x-text="currencySymbol">$</span><span x-text="taxAmount.toFixed(2)"></span></span>
                </div>

                <div class="p-2.5 rounded-xl bg-purple-50/80 border border-purple-100 flex items-center justify-between text-sm">
                    <span class="font-bold text-purple-900">Total Payable</span>
                    <span class="text-base font-black text-[#635BFF]"><span x-text="currencySymbol">$</span><span x-text="grandTotal.toFixed(2)"></span></span>
                </div>

                <!-- Payment Method Buttons -->
                <div class="pt-1">
                    <label class="text-[10px] font-bold uppercase text-slate-400 block mb-1">Payment Method</label>
                    <div class="grid grid-cols-4 gap-1.5">
                        <button type="button" @click="paymentMethod = 'cash'"
                                :class="paymentMethod === 'cash' ? 'bg-[#101B2D] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                                class="py-1.5 rounded-lg text-xs font-semibold text-center transition">Cash</button>
                        <button type="button" @click="paymentMethod = 'card'"
                                :class="paymentMethod === 'card' ? 'bg-[#101B2D] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                                class="py-1.5 rounded-lg text-xs font-semibold text-center transition">Card</button>
                        <button type="button" @click="paymentMethod = 'bkash'"
                                :class="paymentMethod === 'bkash' ? 'bg-[#101B2D] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                                class="py-1.5 rounded-lg text-xs font-semibold text-center transition">bKash</button>
                        <button type="button" @click="paymentMethod = 'bank'"
                                :class="paymentMethod === 'bank' ? 'bg-[#101B2D] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                                class="py-1.5 rounded-lg text-xs font-semibold text-center transition">Bank</button>
                    </div>
                </div>

                <!-- Paid Input -->
                <div class="flex items-center justify-between pt-1">
                    <span class="text-slate-600 font-medium">Tendered / Paid</span>
                    <div class="relative w-32">
                        <span class="absolute inset-y-0 left-0 pl-2 flex items-center font-mono text-slate-400" x-text="currencySymbol">$</span>
                        <input type="number" step="0.01" x-model.number="paidAmount"
                               class="w-full pl-6 pr-2 py-1 border border-slate-200 rounded-lg text-xs font-black text-right text-slate-900 bg-white">
                    </div>
                </div>

                <div x-show="changeDue > 0" class="flex items-center justify-between text-emerald-700 font-semibold text-xs">
                    <span>Change Due</span>
                    <span><span x-text="currencySymbol">$</span><span x-text="changeDue.toFixed(2)"></span></span>
                </div>
            </div>

            <!-- Complete Sale Action Button -->
            <div class="pt-4 mt-auto">
                <button type="button"
                        @click="submitSale()"
                        :disabled="isSubmitting || cart.length === 0"
                        class="w-full py-3 px-4 rounded-xl bg-[#635BFF] hover:bg-[#5249e0] disabled:opacity-50 text-white font-bold text-sm shadow-lg shadow-[#635BFF]/30 transition flex items-center justify-center gap-2">
                    <i data-lucide="check" class="w-4 h-4" x-show="!isSubmitting"></i>
                    <i data-lucide="loader-2" class="w-4 h-4 animate-spin" x-show="isSubmitting"></i>
                    <span x-text="isSubmitting ? 'Processing...' : 'Complete & Print Receipt'"></span>
                </button>
            </div>

        </div>

        <!-- ================= MODAL: RECEIPT & PRINT ================= -->
        <div x-show="showReceiptModal" x-cloak
             class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-slate-200 relative text-slate-900"
                 @click.away="showReceiptModal = false">

                <!-- Header Actions -->
                <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
                    <span class="text-xs font-bold text-emerald-600 flex items-center gap-1.5">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                        <span>Order Finalized</span>
                    </span>
                    <button type="button" @click="showReceiptModal = false" class="text-slate-400 hover:text-slate-600">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <!-- Printable Area -->
                <div id="printableReceiptArea" class="p-2 text-xs font-mono">
                    <div class="text-center mb-4">
                        <h2 class="text-base font-black tracking-tight uppercase">InoManage ERP</h2>
                        <p class="text-[10px] text-slate-500">Global Cloud Business Platform</p>
                        <p class="text-[10px] text-slate-500">Invoice: <strong x-text="completedSale?.invoice_no"></strong></p>
                        <p class="text-[9px] text-slate-400" x-text="completedSale?.date"></p>
                    </div>

                    <div class="border-t border-b border-dashed border-slate-300 py-2 my-2 space-y-1">
                        <template x-for="item in completedSale?.items" :key="item.id">
                            <div class="flex justify-between">
                                <span class="truncate max-w-[180px]" x-text="item.product?.name"></span>
                                <span><span x-text="item.quantity"></span> x $<span x-text="parseFloat(item.unit_price).toFixed(2)"></span></span>
                            </div>
                        </template>
                    </div>

                    <div class="space-y-1 pt-1 text-right">
                        <div class="flex justify-between">
                            <span>Subtotal:</span>
                            <span>$<span x-text="parseFloat(completedSale?.subtotal || 0).toFixed(2)"></span></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Tax:</span>
                            <span>$<span x-text="parseFloat(completedSale?.tax_amount || 0).toFixed(2)"></span></span>
                        </div>
                        <div class="flex justify-between font-black text-sm pt-1 border-t border-slate-200">
                            <span>Total:</span>
                            <span>$<span x-text="parseFloat(completedSale?.total_amount || 0).toFixed(2)"></span></span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Paid via <strong class="uppercase" x-text="completedSale?.payment_method"></strong>:</span>
                            <span>$<span x-text="parseFloat(completedSale?.paid_amount || 0).toFixed(2)"></span></span>
                        </div>
                    </div>

                    <div class="text-center mt-6 pt-4 border-t border-dashed border-slate-300 text-[10px] text-slate-500">
                        <p>Thank you for your business!</p>
                        <p class="text-[8px] text-slate-400 mt-0.5">Powered by InoManage Cloud Enterprise</p>
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="mt-6 flex gap-2">
                    <button type="button" @click="printReceipt()"
                            class="flex-1 py-2 px-3 rounded-xl bg-[#635BFF] hover:bg-[#5249e0] text-white text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-sm">
                        <i data-lucide="printer" class="w-4 h-4"></i>
                        <span>Print Receipt</span>
                    </button>
                    <button type="button" @click="showReceiptModal = false"
                            class="py-2 px-4 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                        New Order
                    </button>
                </div>

            </div>
        </div>

    </div>
</x-app-layout>
