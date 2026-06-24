<div x-data="posApp" class="animate-fade-in flex h-[calc(100vh-120px)] space-x-6">
    <!-- Menu Section -->
    <div class="flex-1 flex flex-col space-y-4">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-100">POS Terminal</h1>
        
        <!-- Category Tabs -->
        <div class="flex space-x-2 overflow-x-auto pb-2 no-scrollbar">
            @foreach($categories as $cat)
            <button @click="activeCat = {{ $cat->id }}" 
                    :class="activeCat === {{ $cat->id }} ? 'bg-indigo-600 text-white shadow-md' : 'bg-white/60 dark:bg-slate-800/60 text-slate-600 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-700'"
                    class="px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-all duration-200 backdrop-blur-sm border border-slate-200 dark:border-slate-700">
                {{ $cat->name }}
            </button>
            @endforeach
        </div>

        <!-- Menu Grid -->
        <div class="flex-1 overflow-y-auto pr-2 no-scrollbar">
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($items as $item)
                <div x-show="activeCat === {{ $item->category_id }}" class="glass-card p-4 cursor-pointer hover:border-indigo-400 dark:hover:border-indigo-500 flex flex-col justify-between group" @click="addToTicket({ id: {{ $item->id }}, name: '{{ addslashes($item->name) }}', price: {{ $item->price }} })">
                    <div>
                        <div class="h-24 bg-slate-100 dark:bg-slate-800 rounded-lg mb-3 flex items-center justify-center text-slate-400 group-hover:bg-indigo-50 dark:group-hover:bg-indigo-900/30 transition-colors">
                            <i class="fa-solid fa-utensils text-2xl opacity-50"></i>
                        </div>
                        <h3 class="font-semibold text-slate-800 dark:text-slate-200 leading-tight">{{ $item->name }}</h3>
                    </div>
                    <div class="mt-3 flex justify-between items-center">
                        <span class="text-indigo-600 dark:text-indigo-400 font-bold">${{ number_format($item->price, 2) }}</span>
                        <button class="w-8 h-8 rounded-full bg-indigo-50 dark:bg-slate-700 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-600 hover:text-white dark:hover:bg-indigo-500 transition-colors flex items-center justify-center">
                            <i class="fa-solid fa-plus text-sm"></i>
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Order Ticket Panel -->
    <div class="w-80 glass-panel flex flex-col overflow-hidden">
        <div class="p-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
            <h2 class="font-bold text-slate-800 dark:text-slate-100">Current Order</h2>
            <div class="mt-2 flex space-x-2 mb-3">
                <button @click="orderType = 'Dine In'" :class="orderType === 'Dine In' ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700'" class="flex-1 py-1 text-xs font-medium rounded transition-colors">Dine In</button>
                <button @click="orderType = 'Room Service'" :class="orderType === 'Room Service' ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700'" class="flex-1 py-1 text-xs font-medium rounded transition-colors">Room Service</button>
            </div>
            
            <div x-show="orderType === 'Room Service'" class="animate-fade-in">
                <label class="block text-xs font-medium text-slate-500 mb-1">Select Guest Room</label>
                <select x-model="selectedRoom" class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-sm p-2 outline-none focus:border-indigo-500 text-slate-700 dark:text-slate-300">
                    <option value="">-- Choose Room --</option>
                    @foreach($activeCheckins as $checkin)
                        <option value="{{ $checkin->room_id }}">Room {{ $checkin->room->number }} - {{ $checkin->guest->first_name }} {{ $checkin->guest->last_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div class="flex-1 overflow-y-auto p-4 flex flex-col" :class="ticket.length === 0 ? 'items-center justify-center text-slate-400 dark:text-slate-500' : ''">
            <template x-if="ticket.length === 0">
                <div class="text-center">
                    <i class="fa-solid fa-receipt text-4xl mb-3 opacity-30"></i>
                    <p class="text-sm">Ticket is empty.</p>
                    <p class="text-xs mt-1">Select items to add.</p>
                </div>
            </template>
            
            <template x-for="(item, index) in ticket" :key="index">
                <div class="flex justify-between items-center mb-3 text-sm text-slate-700 dark:text-slate-300 border-b border-slate-100 dark:border-slate-700/50 pb-2">
                    <div class="flex-1">
                        <div class="font-semibold" x-text="item.name"></div>
                        <div class="text-xs text-slate-500" x-text="`$${item.price.toFixed(2)} x ${item.quantity}`"></div>
                    </div>
                    <div class="font-bold text-slate-800 dark:text-slate-200" x-text="`$${(item.price * item.quantity).toFixed(2)}`"></div>
                    <button @click="removeFromTicket(index)" class="ml-3 text-red-400 hover:text-red-600"><i class="fa-solid fa-times"></i></button>
                </div>
            </template>
        </div>
        
        <div class="p-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50 space-y-2">
            <div class="flex justify-between text-sm text-slate-600 dark:text-slate-400">
                <span>Subtotal</span>
                <span x-text="`$${subtotal.toFixed(2)}`"></span>
            </div>
            <div class="flex justify-between text-sm text-slate-600 dark:text-slate-400">
                <span>Tax (10%)</span>
                <span x-text="`$${tax.toFixed(2)}`"></span>
            </div>
            <div class="flex justify-between text-lg font-bold text-slate-800 dark:text-slate-100 pt-2 border-t border-slate-200 dark:border-slate-700">
                <span>Total</span>
                <span class="text-indigo-600 dark:text-indigo-400" x-text="`$${total.toFixed(2)}`"></span>
            </div>
            <button @click="placeOrder" :disabled="ticket.length === 0 || loading" class="w-full btn-primary py-3 mt-4 text-sm tracking-wide shadow-lg shadow-indigo-500/30 disabled:opacity-50 disabled:cursor-not-allowed">
                <span x-show="!loading">PLACE ORDER</span>
                <span x-show="loading"><i class="fa-solid fa-spinner fa-spin"></i> PROCESSING</span>
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('posApp', () => ({
        activeCat: {{ $categories->first()->id ?? 0 }},
        ticket: [],
        orderType: 'Dine In',
        selectedRoom: '',
        loading: false,
        
        get subtotal() {
            return this.ticket.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        },
        get tax() {
            return this.subtotal * 0.10;
        },
        get total() {
            return this.subtotal + this.tax;
        },
        addToTicket(item) {
            let existing = this.ticket.find(i => i.id === item.id);
            if(existing) {
                existing.quantity++;
            } else {
                this.ticket.push({...item, quantity: 1});
            }
        },
        removeFromTicket(index) {
            this.ticket.splice(index, 1);
        },
        placeOrder() {
            if(this.ticket.length === 0) return;
            if(this.orderType === 'Room Service' && !this.selectedRoom) {
                alert('Please select a room for Room Service.');
                return;
            }
            this.loading = true;
            
            fetch('/fnb/orders', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    items: this.ticket.map(i => ({ menu_item_id: i.id, quantity: i.quantity })),
                    order_type: this.orderType,
                    room_id: this.orderType === 'Room Service' ? this.selectedRoom : null
                })
            }).then(res => res.json()).then(data => {
                this.loading = false;
                if(data.success) {
                    alert('Order placed successfully! If Room Service, it was posted to the guest folio.');
                    this.ticket = [];
                    this.selectedRoom = '';
                } else {
                    alert('Error placing order: ' + data.message);
                }
            }).catch(err => {
                this.loading = false;
                alert('Connection error');
            });
        }
    }));
});
</script>
