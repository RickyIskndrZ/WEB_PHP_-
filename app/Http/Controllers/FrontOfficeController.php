<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\Guest;
use App\Models\CheckIn;
use App\Models\CheckOut;
use App\Models\CleaningTask;
use App\Models\Invoice;
use Carbon\Carbon;

class FrontOfficeController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_guests' => Guest::count(),
            'total_rooms' => Room::count(),
            'occupied_rooms' => Room::where('status', 'Occupied')->count(),
            'available_rooms' => Room::where('status', 'Available')->count(),
        ];
        return view('frontoffice.dashboard', compact('stats'));
    }

    public function reservations()
    {
        $reservations = Reservation::join('guests', 'reservations.guest_id', '=', 'guests.id')
            ->leftJoin('rooms', 'reservations.room_id', '=', 'rooms.id')
            ->select('reservations.*', 'guests.first_name', 'guests.last_name', 'rooms.number as room_number')
            ->orderBy('reservations.created_at', 'desc')
            ->get();
        $guests = Guest::all();
        $roomTypes = \App\Models\RoomType::all();
        return view('frontoffice.reservations', compact('reservations', 'guests', 'roomTypes'));
    }

    public function createReservation(Request $request)
    {
        $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'room_type_id' => 'required|exists:room_types,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
        ]);

        $roomType = \App\Models\RoomType::find($request->room_type_id);
        $nights = Carbon::parse($request->check_out_date)->diffInDays(Carbon::parse($request->check_in_date));
        $total = $roomType->base_price * $nights;

        Reservation::create([
            'guest_id' => $request->guest_id,
            'room_type_id' => $request->room_type_id,
            'check_in_date' => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'status' => 'Confirmed',
            'total_amount' => $total
        ]);

        return response()->json(['success' => true]);
    }

    public function checkIn($id)
    {
        $reservation = Reservation::findOrFail($id);
        
        if ($reservation->status !== 'Confirmed') {
            return response('Reservation is not in confirmed state', 400);
        }

        // Assign a room if not assigned
        if (!$reservation->room_id) {
            $room = Room::where('room_type_id', $reservation->room_type_id)
                ->where('status', 'Available')->first();
            if ($room) {
                $reservation->room_id = $room->id;
            } else {
                return response('No available rooms of this type', 400);
            }
        } else {
            $room = Room::find($reservation->room_id);
        }

        $reservation->status = 'Checked In';
        $reservation->save();

        if ($room) {
            $room->status = 'Occupied';
            $room->save();
        }

        // Record checkin
        $checkin = CheckIn::create([
            'reservation_id' => $reservation->id,
            'guest_id' => $reservation->guest_id,
            'room_id' => $reservation->room_id,
            'check_in_time' => Carbon::now(),
        ]);

        // Initialize Folio (Invoice)
        Invoice::create([
            'guest_id' => $reservation->guest_id,
            'reservation_id' => $reservation->id,
            'invoice_number' => 'INV-' . strtoupper(uniqid()),
            'status' => 'Pending',
            'subtotal' => $reservation->total_amount,
            'tax' => $reservation->total_amount * 0.10,
            'discount' => 0,
            'total' => $reservation->total_amount * 1.10,
            'notes' => 'Room charges'
        ]);

        return response()->json(['success' => true]);
    }

    public function getFolio($id)
    {
        $reservation = Reservation::findOrFail($id);
        $invoice = Invoice::where('reservation_id', $reservation->id)->with('items')->first();
        if (!$invoice) {
            return response()->json(['error' => 'No active folio found'], 404);
        }
        
        $invoice->recalculate();
        
        return view('frontoffice.partials.checkout_modal', compact('reservation', 'invoice'));
    }

    public function addCharge(Request $request, $invoiceId)
    {
        $invoice = Invoice::findOrFail($invoiceId);
        $request->validate([
            'description' => 'required|string',
            'amount' => 'required|numeric'
        ]);

        $invoice->items()->create([
            'description' => $request->description,
            'quantity' => 1,
            'unit_price' => $request->amount,
            'total' => $request->amount
        ]);

        $invoice->subtotal += $request->amount;
        $invoice->tax = $invoice->subtotal * 0.10;
        $invoice->recalculate();

        return response()->json(['success' => true]);
    }

    public function checkOut($id)
    {
        $reservation = Reservation::findOrFail($id);
        
        if ($reservation->status !== 'Checked In') {
            return response('Reservation is not checked in', 400);
        }

        $reservation->status = 'Completed';
        $reservation->save();

        $invoice = Invoice::where('reservation_id', $reservation->id)->first();
        if ($invoice) {
            $invoice->status = 'Paid';
            $invoice->save();
        }

        // Release room and trigger cleaning task
        if ($reservation->room_id) {
            $room = Room::find($reservation->room_id);
            if ($room) {
                $room->status = 'Dirty';
                $room->save();

                CleaningTask::create([
                    'room_id' => $room->id,
                    'status' => 'Pending',
                    'priority' => 'Normal',
                    'scheduled_date' => Carbon::today(),
                ]);
            }
        }

        // Record checkout
        $checkin = CheckIn::where('reservation_id', $reservation->id)->first();
        if ($checkin) {
            CheckOut::create([
                'checkin_id' => $checkin->id,
                'check_out_time' => Carbon::now(),
            ]);
        }

        return response()->json(['success' => true]);
    }
}
