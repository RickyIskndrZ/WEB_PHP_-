<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\CleaningTask;
use Carbon\Carbon;

class HousekeepingController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'dirty_rooms' => Room::where('status', 'Dirty')->count(),
            'cleaning_rooms' => Room::where('status', 'Cleaning')->count(),
            'pending_tasks' => CleaningTask::where('status', 'Pending')->count(),
        ];
        return view('housekeeping.dashboard', compact('stats'));
    }

    public function tasks()
    {
        $tasks = CleaningTask::join('rooms', 'cleaning_tasks.room_id', '=', 'rooms.id')
            ->leftJoin('users', 'cleaning_tasks.assigned_to_id', '=', 'users.id')
            ->select('cleaning_tasks.*', 'rooms.number as room_number', 'users.name as assigned_to')
            ->orderBy('cleaning_tasks.scheduled_date', 'asc')
            ->get();
        return view('housekeeping.tasks', compact('tasks'));
    }

    public function startTask($id)
    {
        $task = CleaningTask::findOrFail($id);
        if ($task->status !== 'Pending') {
            return response('Task is not pending', 400);
        }

        $task->status = 'In Progress';
        $task->save();

        if ($task->room_id) {
            $room = Room::find($task->room_id);
            if ($room) {
                $room->status = 'Cleaning';
                $room->save();
            }
        }

        // Return a response that triggers an HTMX refresh or just success
        return response()->json(['success' => true]);
    }

    public function completeTask($id)
    {
        $task = CleaningTask::findOrFail($id);
        
        $task->status = 'Completed';
        $task->completed_at = Carbon::now();
        $task->save();

        if ($task->room_id) {
            $room = Room::find($task->room_id);
            if ($room) {
                $room->status = 'Available'; // Assuming no separate inspection step for now
                $room->save();
            }
        }

        return response()->json(['success' => true]);
    }
}
