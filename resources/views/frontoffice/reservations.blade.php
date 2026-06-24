<div class="animate-fade-in space-y-6" x-data="{ showAddModal: false }">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Reservations</h1>
        <button @click="showAddModal = true" class="btn-primary flex items-center"><i class="fa-solid fa-plus mr-2"></i> Add Reservation</button>
    </div>

    <div class="glass-panel overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-100/50 dark:bg-slate-800/50 text-slate-500 dark:text-slate-400 text-sm uppercase tracking-wider">
                    <th class="p-4 font-semibold border-b border-slate-200 dark:border-slate-700">Guest</th>
                    <th class="p-4 font-semibold border-b border-slate-200 dark:border-slate-700">Room</th>
                    <th class="p-4 font-semibold border-b border-slate-200 dark:border-slate-700">Check-in</th>
                    <th class="p-4 font-semibold border-b border-slate-200 dark:border-slate-700">Check-out</th>
                    <th class="p-4 font-semibold border-b border-slate-200 dark:border-slate-700">Status</th>
                    <th class="p-4 font-semibold border-b border-slate-200 dark:border-slate-700">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200/50 dark:divide-slate-700/50">
                @foreach($reservations as $res)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors">
                    <td class="p-4 font-medium text-slate-800 dark:text-slate-200">{{ $res->first_name }} {{ $res->last_name }}</td>
                    <td class="p-4 text-slate-600 dark:text-slate-400">Room {{ $res->room_number ?? 'Unassigned' }}</td>
                    <td class="p-4 text-slate-600 dark:text-slate-400">{{ \Carbon\Carbon::parse($res->check_in_date)->format('M d, Y') }}</td>
                    <td class="p-4 text-slate-600 dark:text-slate-400">{{ \Carbon\Carbon::parse($res->check_out_date)->format('M d, Y') }}</td>
                    <td class="p-4">
                        @if($res->status == 'Confirmed')
                            <span class="bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400 px-2 py-1 rounded text-xs font-semibold uppercase tracking-wide">{{ $res->status }}</span>
                        @elseif($res->status == 'Checked In')
                            <span class="bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400 px-2 py-1 rounded text-xs font-semibold uppercase tracking-wide">{{ $res->status }}</span>
                        @else
                            <span class="bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-400 px-2 py-1 rounded text-xs font-semibold uppercase tracking-wide">{{ $res->status }}</span>
                        @endif
                    </td>
                    <td class="p-4">
                        @if($res->status == 'Confirmed')
                        <button hx-post="/fo/checkin/{{ $res->id }}" hx-on::after-request="htmx.ajax('GET', '/fo/reservations', '#main-content')" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 font-medium text-sm">Check In</button>
                        @elseif($res->status == 'Checked In')
                        <button hx-get="/fo/checkout/{{ $res->id }}/folio" hx-target="#modal-container" class="text-emerald-600 hover:text-emerald-800 dark:text-emerald-400 dark:hover:text-emerald-300 font-medium text-sm">Check Out</button>
                        @else
                        <span class="text-slate-400 dark:text-slate-500 text-sm">Completed</span>
                        @endif
                    </td>
                </tr>
                @endforeach
                @if($reservations->isEmpty())
                <tr>
                    <td colspan="6" class="p-8 text-center text-slate-500">No reservations found.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
    </div>

    <!-- Create Reservation Modal -->
    <div x-show="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm" style="display: none;">
        <div @click.away="showAddModal = false" class="glass-card w-full max-w-md p-6 relative">
            <button @click="showAddModal = false" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
            <h2 class="text-xl font-bold text-slate-800 dark:text-slate-100 mb-4">New Reservation</h2>
            <form hx-post="/fo/reservations" hx-on::after-request="htmx.ajax('GET', '/fo/reservations', '#main-content'); showAddModal = false;">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Guest</label>
                        <select name="guest_id" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 p-2 text-sm text-slate-700 dark:text-slate-300 outline-none focus:border-indigo-500" required>
                            <option value="">Select Guest</option>
                            @foreach($guests as $guest)
                                <option value="{{ $guest->id }}">{{ $guest->first_name }} {{ $guest->last_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Room Type</label>
                        <select name="room_type_id" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 p-2 text-sm text-slate-700 dark:text-slate-300 outline-none focus:border-indigo-500" required>
                            <option value="">Select Room Type</option>
                            @foreach($roomTypes as $type)
                                <option value="{{ $type->id }}">{{ $type->name }} (${{ $type->base_price }}/night)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Check-in</label>
                            <input type="date" name="check_in_date" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 p-2 text-sm text-slate-700 dark:text-slate-300 outline-none focus:border-indigo-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Check-out</label>
                            <input type="date" name="check_out_date" class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 p-2 text-sm text-slate-700 dark:text-slate-300 outline-none focus:border-indigo-500" required>
                        </div>
                    </div>
                    <button type="submit" class="w-full btn-primary mt-6">Confirm Reservation</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Container for Checkout Folio Modal -->
    <div id="modal-container"></div>
</div>
