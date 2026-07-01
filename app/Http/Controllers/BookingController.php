<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with('room')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard', compact('bookings'));
    }

    public function create(Room $room)
    {
        return view('home.room_detail', compact('room'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'special_requests' => 'nullable|string|max:1000',
        ]);

        $room = Room::findOrFail($request->room_id);

        if ($request->guests > $room->max_guests) {
            return back()->withErrors(['guests' => 'Maximum of ' . $room->max_guests . ' guests allowed for this room.']);
        }

        if ($this->isRoomBooked($room->id, $request->check_in, $request->check_out)) {
            return back()->withErrors(['dates' => 'Room is not available for the selected dates.']);
        }

        $nights = now()->parse($request->check_in)->diffInDays(now()->parse($request->check_out));
        $totalPrice = $nights * (float) $room->price;

        $booking = Booking::create([
            'booking_ref' => 'HTL-' . strtoupper(str()->random(6)),
            'user_id' => Auth::id(),
            'room_id' => $room->id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'guests' => $request->guests,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'special_requests' => $request->special_requests,
        ]);

        return redirect()->route('bookings.show', $booking)->with('success', 'Booking created successfully!');
    }

    public function show(Booking $booking)
    {
        if ($booking->user_id !== Auth::id() && Auth::user()->usertype !== 'admin') {
            abort(403);
        }

        $booking->load('room');
        return view('home.booking_confirmation', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if (in_array($booking->status, ['pending', 'confirmed'])) {
            $booking->update(['status' => 'cancelled']);
        }

        return back()->with('success', 'Booking cancelled successfully.');
    }

    public function destroy(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->status !== 'cancelled') {
            return back()->with('error', 'Only cancelled bookings can be deleted.');
        }

        $booking->delete();

        return back()->with('success', 'Booking deleted successfully.');
    }

    private function isRoomBooked($roomId, $checkIn, $checkOut)
    {
        return Booking::where('room_id', $roomId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($q) use ($checkIn, $checkOut) {
                $q->whereBetween('check_in', [$checkIn, $checkOut])
                  ->orWhereBetween('check_out', [$checkIn, $checkOut])
                  ->orWhere(function ($q) use ($checkIn, $checkOut) {
                      $q->where('check_in', '<=', $checkIn)
                        ->where('check_out', '>=', $checkOut);
                  });
            })->exists();
    }
}
