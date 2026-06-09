<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Temple;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class DonationController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->isStaff()) {
            $query = Donation::with(['devotee', 'temple']);
            if ($user->isManager()) {
                $query->where('temple_id', $user->temple_id);
            }
            $donations = $query->orderBy('created_at', 'desc')->get();
            if ($request->wantsJson()) {
                return response()->json(['status' => 'success', 'donations' => $donations]);
            }
            return view('admin.donations.index', compact('donations'));
        } else {
            $donations = Donation::with('temple')
                ->where('devotee_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
            if ($request->wantsJson()) {
                return response()->json(['status' => 'success', 'donations' => $donations]);
            }
            return view('devotee.donations.index', compact('donations'));
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'temple_id' => 'required|exists:temples,id',
            'amount' => 'required|numeric|min:1|max:10000000',
            'payment_method' => 'required|string|in:UPI,Card,Net Banking',
            'remarks' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        // Generate a unique donation number (Receipt number)
        // Format: DN-YYYYMMDD-RAND(4)
        $donationNumber = 'DN-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
        
        // Mock a transaction ID
        $transactionId = 'TXN' . strtoupper(bin2hex(random_bytes(5)));

        $donation = Donation::create([
            'donation_number' => $donationNumber,
            'devotee_id' => Auth::id(), // Will be null for guests, but here we require log in to donate
            'temple_id' => $request->temple_id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'transaction_id' => $transactionId,
            'remarks' => $request->remarks,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Donation received successfully. Thank you for your support!',
                'donation' => $donation
            ], 201);
        }

        return redirect()->route('devotee.donations.index')->with('success', 'Donation processed successfully. Thank you for your support!');
    }

    public function show($id, Request $request)
    {
        $donation = Donation::with(['devotee', 'temple'])->findOrFail($id);
        $user = Auth::user();

        $hasAccess = false;
        if ($user->isAdmin()) {
            $hasAccess = true;
        } elseif ($user->isManager() && $donation->temple_id == $user->temple_id) {
            $hasAccess = true;
        } elseif ($user->role === 'devotee' && $donation->devotee_id == $user->id) {
            $hasAccess = true;
        }

        if (!$hasAccess) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Unauthorized action.'], 403);
            }
            abort(403, 'Unauthorized action.');
        }

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'donation' => $donation]);
        }

        return view('admin.donations.receipt', compact('donation'));
    }
}
