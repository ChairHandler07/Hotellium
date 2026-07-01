<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Room;
use App\Models\Booking;
use App\Models\ContactInquiry;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        if (!Auth::id()) {
            return redirect()->route('login');
        }

        $usertype = Auth::user()->usertype;

        if ($usertype == 'user') {
            $rooms = Room::where('status', 'available')->get();
            return view('home.index', compact('rooms'));
        } else if ($usertype == 'admin') {
            $stats = [
                'total_rooms' => Room::count(),
                'total_bookings' => Booking::count(),
                'pending_bookings' => Booking::where('status', 'pending')->count(),
                'total_inquiries' => ContactInquiry::where('is_read', false)->count(),
                'revenue' => Booking::where('payment_status', 'paid')->sum('total_price'),
                'total_users' => User::where('usertype', 'user')->count(),
            ];
            $recentBookings = Booking::with(['user', 'room'])
                ->latest()
                ->take(5)
                ->get();
            $bookingsByMonth = Booking::selectRaw("DATE_FORMAT(created_at, '%m') as month, COUNT(*) as count")
                ->where('created_at', '>=', now()->subYear())
                ->groupBy('month')
                ->orderBy('month')
                ->pluck('count', 'month');

            return view('admin.dashboard', compact('stats', 'recentBookings', 'bookingsByMonth'));
        }

        return redirect()->back();
    }

    public function home()
    {
        $rooms = Room::where('status', 'available')->get();
        return view('home.index', compact('rooms'));
    }

    public function create_room()
    {
        return view('admin.create_room');
    }

    public function add_room(Request $request)
    {
        $data = new Room;
        $data->room_title = $request->title;
        $data->description = $request->description;
        $data->price = $request->price;
        $data->wifi = $request->wifi;
        $data->room_type = $request->type;
        $data->max_guests = $request->max_guests ?? 2;
        $data->phone = $request->phone;
        $image = $request->image;

        if ($image) {
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $request->image->move('room', $imagename);
            $data->image = $imagename;
        }

        $data->save();

        return redirect()->back()->with('success', 'Room added successfully!');
    }

    public function view_room()
    {
        $data = Room::all();
        return view('admin.view_room', compact('data'));
    }

    public function room_delete($id)
    {
        $data = Room::find($id);
        if ($data) {
            $data->delete();
        }
        return redirect()->back()->with('success', 'Room deleted successfully!');
    }

    public function room_update($id)
    {
        $data = Room::find($id);
        return view('admin.update_room', compact('data'));
    }

    public function edit_room(Request $request, $id)
    {
        $data = Room::find($id);
        $data->room_title = $request->title;
        $data->description = $request->description;
        $data->price = $request->price;
        $data->wifi = $request->wifi;
        $data->room_type = $request->type;
        $data->max_guests = $request->max_guests ?? 2;
        $data->phone = $request->phone;
        $image = $request->image;

        if ($image) {
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $request->image->move('room', $imagename);
            $data->image = $imagename;
        }

        $data->save();

        return redirect()->back()->with('success', 'Room updated successfully!');
    }

    public function bookings()
    {
        $bookings = Booking::with(['user', 'room'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.bookings', compact('bookings'));
    }

    public function updateBookingStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        if ($request->has('status')) {
            $booking->status = $request->status;
        }

        if ($request->has('payment_status')) {
            $booking->payment_status = $request->payment_status;
        }

        $booking->save();

        return redirect()->back()->with('success', 'Booking updated successfully!');
    }

    public function deleteBooking($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->status !== 'cancelled') {
            return back()->with('error', 'Only cancelled bookings can be deleted.');
        }

        $booking->delete();

        return redirect()->back()->with('success', 'Booking deleted successfully!');
    }

    public function inquiries()
    {
        $inquiries = ContactInquiry::orderBy('created_at', 'desc')->get();
        return view('admin.inquiries', compact('inquiries'));
    }

    public function markInquiryRead($id)
    {
        $inquiry = ContactInquiry::findOrFail($id);
        $inquiry->is_read = true;
        $inquiry->save();

        return redirect()->back();
    }
}
