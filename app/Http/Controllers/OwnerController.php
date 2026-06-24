<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Room;
use App\Models\ApprovalRequest;
use Carbon\Carbon;

class OwnerController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'revenue' => Invoice::where('status', 'Paid')->sum('total'),
            'occupancy_rate' => Room::count() > 0 
                ? round((Room::where('status', 'Occupied')->count() / Room::count()) * 100, 2) 
                : 0,
            'pending_approvals' => ApprovalRequest::where('status', 'Pending')->count(),
        ];
        return view('owner.dashboard', compact('stats'));
    }

    public function approvals()
    {
        $approvals = ApprovalRequest::leftJoin('users as requesters', 'approval_requests.requested_by_id', '=', 'requesters.id')
            ->select('approval_requests.*', 'requesters.name as requested_by_name')
            ->orderBy('approval_requests.created_at', 'desc')
            ->get();
        return view('owner.approvals', compact('approvals'));
    }

    public function submitRequest(Request $request)
    {
        $request->validate([
            'request_type' => 'required|string',
            'amount' => 'required|numeric',
            'reason' => 'required|string',
            'reference' => 'nullable|string'
        ]);

        ApprovalRequest::create([
            'request_type' => $request->request_type,
            'amount' => $request->amount,
            'reason' => $request->reason,
            'reference' => $request->reference,
            'status' => 'Pending'
        ]);

        return response()->json(['success' => true]);
    }

    public function approve($id)
    {
        $approval = ApprovalRequest::findOrFail($id);
        if ($approval->status !== 'Pending') {
            return response('Approval is not pending', 400);
        }

        $approval->status = 'Approved';
        $approval->responded_at = Carbon::now();
        $approval->save();

        if ($approval->reference && str_starts_with($approval->reference, 'INV-')) {
            $invoice = Invoice::where('invoice_number', $approval->reference)->first();
            if ($invoice) {
                $invoice->discount += $approval->amount;
                $invoice->recalculate();
            }
        }

        return response()->json(['success' => true]);
    }

    public function reject($id)
    {
        $approval = ApprovalRequest::findOrFail($id);
        
        $approval->status = 'Rejected';
        $approval->responded_at = Carbon::now();
        $approval->save();

        return response()->json(['success' => true]);
    }
}
