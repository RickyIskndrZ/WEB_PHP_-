<div class="animate-fade-in space-y-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Approval Requests</h1>
    </div>

    <div class="grid gap-4">
        @foreach($approvals as $approval)
        <div class="glass-panel p-5 flex flex-col md:flex-row md:items-center justify-between border-l-4 {{ $approval->status === 'Pending' ? 'border-l-red-500' : ($approval->status === 'Approved' ? 'border-l-emerald-500' : 'border-l-slate-400') }}">
            <div class="mb-4 md:mb-0">
                <div class="flex items-center space-x-3 mb-1">
                    <span class="font-bold text-slate-800 dark:text-slate-100 text-lg">{{ $approval->request_type }} Request</span>
                    <span class="px-2 py-0.5 rounded text-xs font-semibold uppercase tracking-wide 
                        {{ $approval->status === 'Pending' ? 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' : 
                          ($approval->status === 'Approved' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 
                          'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-400') }}">
                        {{ $approval->status }}
                    </span>
                </div>
                <p class="text-slate-600 dark:text-slate-300 text-sm mb-2">
                    <i class="fa-regular fa-user mr-1 opacity-70"></i> Requested by <span class="font-medium">{{ $approval->requested_by_name ?? 'System' }}</span>
                    &bull; <i class="fa-regular fa-clock mr-1 ml-2 opacity-70"></i> {{ \Carbon\Carbon::parse($approval->created_at)->diffForHumans() }}
                </p>
                <div class="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-lg border border-slate-100 dark:border-slate-800 text-sm text-slate-700 dark:text-slate-300 inline-block">
                    <span class="font-medium">Amount:</span> <span class="text-indigo-600 dark:text-indigo-400 font-bold">${{ number_format($approval->amount, 2) }}</span>
                    <span class="mx-2 text-slate-300">|</span>
                    <span class="font-medium">Reason:</span> "{{ $approval->reason }}"
                </div>
            </div>
            
            <div class="flex space-x-3 shrink-0">
                @if($approval->status === 'Pending')
                <button hx-post="/owner/approvals/{{ $approval->id }}/reject" hx-on::after-request="htmx.ajax('GET', '/owner/approvals', '#main-content')" class="btn-secondary text-sm"><i class="fa-solid fa-xmark text-red-500 mr-1"></i> Reject</button>
                <button hx-post="/owner/approvals/{{ $approval->id }}/approve" hx-on::after-request="htmx.ajax('GET', '/owner/approvals', '#main-content')" class="btn-primary text-sm shadow-emerald-500/30 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 border-none"><i class="fa-solid fa-check mr-1"></i> Approve</button>
                @else
                <button class="btn-secondary text-sm opacity-50 cursor-not-allowed" disabled>Processed</button>
                @endif
            </div>
        </div>
        @endforeach

        @if($approvals->isEmpty())
        <div class="glass-card p-12 flex flex-col items-center justify-center text-center">
            <i class="fa-solid fa-clipboard-check text-5xl text-slate-300 dark:text-slate-600 mb-4"></i>
            <h3 class="text-xl font-bold text-slate-700 dark:text-slate-300 mb-1">No Approvals Needed</h3>
            <p class="text-slate-500">All pending requests have been processed.</p>
        </div>
        @endif
    </div>
</div>
