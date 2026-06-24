<div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm animate-fade-in" id="checkout-modal" x-data="{ addingCharge: false, requestingDiscount: false, discountAmount: '', discountReason: '' }">
    <div class="glass-card w-full max-w-2xl p-6 relative max-h-[90vh] flex flex-col">
        <button onclick="document.getElementById('modal-container').innerHTML = ''" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>
        
        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100 mb-1">Folio & Checkout</h2>
        <p class="text-sm text-slate-500 mb-6">Reservation #{{ $reservation->id }} &bull; Room {{ $reservation->room->number }}</p>
        
        <div class="flex-1 overflow-y-auto no-scrollbar pr-2 mb-4">
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-slate-700 dark:text-slate-200 border-b border-slate-200 dark:border-slate-700 pb-2">Invoice Details: {{ $invoice->invoice_number }}</h3>
                
                <div class="bg-slate-50/50 dark:bg-slate-800/50 rounded-lg border border-slate-200 dark:border-slate-700 overflow-hidden">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-100 dark:bg-slate-900/50 text-slate-600 dark:text-slate-400">
                            <tr>
                                <th class="p-3 font-semibold">Description</th>
                                <th class="p-3 font-semibold text-center">Qty</th>
                                <th class="p-3 font-semibold text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                            @foreach($invoice->items as $item)
                            <tr class="hover:bg-slate-100/50 dark:hover:bg-slate-800 transition-colors">
                                <td class="p-3 text-slate-800 dark:text-slate-200">{{ $item->description }}</td>
                                <td class="p-3 text-center text-slate-600 dark:text-slate-400">{{ $item->quantity }}</td>
                                <td class="p-3 text-right font-medium text-slate-800 dark:text-slate-200">${{ number_format($item->total, 2) }}</td>
                            </tr>
                            @endforeach
                            @if($invoice->items->isEmpty())
                            <tr>
                                <td colspan="3" class="p-4 text-center text-slate-500 italic">No charges found.</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <!-- Add Custom Charge Form -->
                <div x-show="addingCharge" class="p-4 bg-indigo-50/50 dark:bg-indigo-900/20 rounded-lg border border-indigo-100 dark:border-indigo-800/50 animate-fade-in">
                    <form hx-post="/fo/invoice/{{ $invoice->id }}/charge" hx-on::after-request="htmx.ajax('GET', '/fo/checkout/{{ $reservation->id }}/folio', '#modal-container')" class="flex space-x-3">
                        @csrf
                        <input type="text" name="description" placeholder="Description (e.g. Minibar, Laundry)" class="flex-1 rounded border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-3 py-1.5 text-sm text-slate-700 dark:text-slate-200 outline-none focus:border-indigo-500" required>
                        <input type="number" step="0.01" name="amount" placeholder="Amount ($)" class="w-32 rounded border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-3 py-1.5 text-sm text-slate-700 dark:text-slate-200 outline-none focus:border-indigo-500" required>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-1.5 rounded text-sm font-medium transition-colors">Add</button>
                    </form>
                </div>
                
                <div class="flex justify-between items-center">
                    <button @click="addingCharge = !addingCharge; requestingDiscount = false;" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300"><i class="fa-solid fa-plus mr-1"></i> Add Custom Charge</button>
                    <button @click="requestingDiscount = !requestingDiscount; addingCharge = false;" class="text-sm font-medium text-orange-500 hover:text-orange-700 dark:text-orange-400 dark:hover:text-orange-300"><i class="fa-solid fa-tag mr-1"></i> Request Discount Override</button>
                </div>
                
                <!-- Request Discount Form -->
                <div x-show="requestingDiscount" class="p-4 bg-orange-50/50 dark:bg-orange-900/20 rounded-lg border border-orange-100 dark:border-orange-800/50 animate-fade-in">
                    <form @submit.prevent="
                        fetch('/owner/approvals/request', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                            body: JSON.stringify({ request_type: 'Discount', amount: discountAmount, reason: discountReason, reference: '{{ $invoice->invoice_number }}' })
                        }).then(r => { alert('Discount request sent to Owner!'); requestingDiscount = false; discountAmount = ''; discountReason = ''; })
                    " class="flex flex-col space-y-3">
                        <div class="flex space-x-3">
                            <input type="number" step="0.01" x-model="discountAmount" placeholder="Discount Amount ($)" class="w-1/3 rounded border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-3 py-1.5 text-sm text-slate-700 dark:text-slate-200 outline-none focus:border-orange-500" required>
                            <input type="text" x-model="discountReason" placeholder="Reason for override" class="flex-1 rounded border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-3 py-1.5 text-sm text-slate-700 dark:text-slate-200 outline-none focus:border-orange-500" required>
                        </div>
                        <div class="text-right">
                            <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-1.5 rounded text-sm font-medium transition-colors">Submit to Owner</button>
                        </div>
                    </form>
                </div>

                <!-- Totals -->
                <div class="flex flex-col items-end space-y-1 pt-4 border-t border-slate-200 dark:border-slate-700">
                    <div class="flex justify-between w-64 text-sm text-slate-600 dark:text-slate-400">
                        <span>Subtotal</span>
                        <span>${{ number_format($invoice->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between w-64 text-sm text-slate-600 dark:text-slate-400">
                        <span>Tax (10%)</span>
                        <span>${{ number_format($invoice->tax, 2) }}</span>
                    </div>
                    @if($invoice->discount > 0)
                    <div class="flex justify-between w-64 text-sm text-emerald-600 dark:text-emerald-400 font-medium">
                        <span>Discount Approved</span>
                        <span>-${{ number_format($invoice->discount, 2) }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between w-64 text-xl font-bold text-slate-800 dark:text-slate-100 pt-2 border-t border-slate-200 dark:border-slate-700 mt-2">
                        <span>Total Due</span>
                        <span class="text-indigo-600 dark:text-indigo-400">${{ number_format($invoice->total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="border-t border-slate-200 dark:border-slate-700 pt-4 mt-2 flex justify-end space-x-3 shrink-0">
            <button onclick="document.getElementById('modal-container').innerHTML = ''" class="btn-secondary">Cancel</button>
            <button hx-post="/fo/checkout/{{ $reservation->id }}" hx-on::after-request="document.getElementById('modal-container').innerHTML = ''; htmx.ajax('GET', '/fo/reservations', '#main-content');" class="btn-primary flex items-center bg-emerald-600 hover:bg-emerald-700 border-none shadow-emerald-500/30">
                <i class="fa-solid fa-credit-card mr-2"></i> Pay & Check-out
            </button>
        </div>
    </div>
</div>
