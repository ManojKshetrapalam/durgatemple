<?php

namespace App\Http\Controllers;

use App\Models\DarshanBooking;
use App\Models\Temple;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class DarshanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->isStaff()) {
            $query = DarshanBooking::with(['devotee', 'temple']);
            if ($user->isManager()) {
                $query->where('temple_id', $user->temple_id);
            }
            $bookings = $query->orderBy('created_at', 'desc')->get();
            if ($request->wantsJson()) {
                return response()->json(['status' => 'success', 'bookings' => $bookings]);
            }
            return view('admin.bookings.index', compact('bookings'));
        } else {
            $bookings = DarshanBooking::with('temple')
                ->where('devotee_id', $user->id)
                ->orderBy('booking_date', 'desc')
                ->get();
            if ($request->wantsJson()) {
                return response()->json(['status' => 'success', 'bookings' => $bookings]);
            }
            return view('devotee.bookings.index', compact('bookings'));
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'temple_id' => 'required|exists:temples,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'time_slot' => 'required|string|in:Morning,Afternoon,Evening',
            'number_of_devotees' => 'required|integer|min:1|max:20',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        // Generate a unique booking number
        // Format: BK-YYYYMMDD-RAND(4)
        $bookingNumber = 'BK-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

        $booking = DarshanBooking::create([
            'booking_number' => $bookingNumber,
            'devotee_id' => Auth::id(),
            'temple_id' => $request->temple_id,
            'booking_date' => $request->booking_date,
            'time_slot' => $request->time_slot,
            'number_of_devotees' => $request->number_of_devotees,
            'status' => 'pending',
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Darshan booking requested successfully. Please wait for admin approval.',
                'booking' => $booking
            ], 201);
        }

        return redirect()->route('devotee.bookings.index')->with('success', 'Darshan booking requested successfully. Status: Pending Admin Review.');
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = DarshanBooking::findOrFail($id);
        $user = Auth::user();
        if ($user->isManager() && $booking->temple_id != $user->temple_id) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Unauthorized action.'], 403);
            }
            abort(403, 'Unauthorized action.');
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:accepted,rejected',
            'remarks' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator);
        }

        $booking->update([
            'status' => $request->status,
            'remarks' => $request->remarks,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Booking status updated to ' . $request->status,
                'booking' => $booking
            ]);
        }

        return back()->with('success', 'Booking status updated successfully.');
    }
}
