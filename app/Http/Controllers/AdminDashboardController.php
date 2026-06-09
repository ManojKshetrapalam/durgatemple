<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Temple;
use App\Models\Festival;
use App\Models\DarshanBooking;
use App\Models\Donation;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        if ($user->isManager()) {
            $stats = [
                'pending_bookings' => DarshanBooking::where('temple_id', $user->temple_id)->where('status', 'pending')->count(),
                'accepted_bookings' => DarshanBooking::where('temple_id', $user->temple_id)->where('status', 'accepted')->count(),
                'rejected_bookings' => DarshanBooking::where('temple_id', $user->temple_id)->where('status', 'rejected')->count(),
                'total_donation' => Donation::where('temple_id', $user->temple_id)->sum('amount'),
                'total_temples' => 1,
                'total_festivals' => Festival::where('temple_id', $user->temple_id)->count(),
            ];
        } else {
            $stats = [
                'pending_bookings' => DarshanBooking::where('status', 'pending')->count(),
                'accepted_bookings' => DarshanBooking::where('status', 'accepted')->count(),
                'rejected_bookings' => DarshanBooking::where('status', 'rejected')->count(),
                'total_donation' => Donation::sum('amount'),
                'total_temples' => Temple::count(),
                'total_festivals' => Festival::count(),
            ];
        }

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'statistics' => $stats]);
        }

        return view('admin.dashboard', compact('stats'));
    }

    public function devotees(Request $request)
    {
        $user = auth()->user();
        if ($user->isManager()) {
            $devotees = User::where('role', 'devotee')
                ->where(function($q) use ($user) {
                    $q->whereHas('bookings', function($b) use ($user) {
                        $b->where('temple_id', $user->temple_id);
                    })->orWhereHas('donations', function($d) use ($user) {
                        $d->where('temple_id', $user->temple_id);
                    });
                })
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $devotees = User::where('role', 'devotee')->orderBy('created_at', 'desc')->get();
        }

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'devotees' => $devotees]);
        }

        return view('admin.devotees.index', compact('devotees'));
    }

    public function search(Request $request)
    {
        $user = auth()->user();
        $queryType = $request->input('type');
        $queryValue = $request->input('query');
        $results = null;

        if ($queryType && $queryValue) {
            switch ($queryType) {
                case 'booking':
                    $query = DarshanBooking::with(['devotee', 'temple'])
                        ->where('booking_number', 'like', "%{$queryValue}%");
                    if ($user->isManager()) {
                        $query->where('temple_id', $user->temple_id);
                    }
                    $results = $query->get();
                    break;
                case 'receipt':
                    $query = Donation::with(['devotee', 'temple'])
                        ->where('donation_number', 'like', "%{$queryValue}%");
                    if ($user->isManager()) {
                        $query->where('temple_id', $user->temple_id);
                    }
                    $results = $query->get();
                    break;
                case 'devotee':
                    // Search devotee bookings and details by mobile number
                    if ($user->isManager()) {
                        $results = User::with([
                            'bookings' => function($q) use ($user) {
                                $q->where('temple_id', $user->temple_id)->with('temple');
                            },
                            'donations' => function($q) use ($user) {
                                $q->where('temple_id', $user->temple_id)->with('temple');
                            }
                        ])
                        ->where('role', 'devotee')
                        ->where('mobile', 'like', "%{$queryValue}%")
                        ->where(function($q) use ($user) {
                            $q->whereHas('bookings', function($b) use ($user) {
                                $b->where('temple_id', $user->temple_id);
                            })->orWhereHas('donations', function($d) use ($user) {
                                $d->where('temple_id', $user->temple_id);
                            });
                        })
                        ->get();
                    } else {
                        $results = User::with(['bookings.temple', 'donations.temple'])
                            ->where('role', 'devotee')
                            ->where('mobile', 'like', "%{$queryValue}%")
                            ->get();
                    }
                    break;
            }
        }

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'query_type' => $queryType,
                'query_value' => $queryValue,
                'results' => $results
            ]);
        }

        return view('admin.search', compact('results', 'queryType', 'queryValue'));
    }

    public function reports(Request $request)
    {
        $user = auth()->user();
        $reportType = $request->input('report_type');
        $startDate = $request->input('start_date', date('Y-m-d', strtotime('-30 days')));
        $endDate = $request->input('end_date', date('Y-m-d'));
        
        if ($user->isManager()) {
            $templeId = $user->temple_id;
            $temples = Temple::where('id', $user->temple_id)->get();
        } else {
            $templeId = $request->input('temple_id');
            $temples = Temple::all();
        }

        $data = null;

        if ($reportType) {
            switch ($reportType) {
                case 'darshan':
                    $query = DarshanBooking::with(['devotee', 'temple'])
                        ->whereBetween('booking_date', [$startDate, $endDate]);
                    if ($user->isManager()) {
                        $query->where('temple_id', $user->temple_id);
                    } elseif ($templeId) {
                        $query->where('temple_id', $templeId);
                    }
                    $data = $query->orderBy('booking_date', 'asc')->get();
                    break;

                case 'donation':
                    $query = Donation::with(['devotee', 'temple'])
                        ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
                    if ($user->isManager()) {
                        $query->where('temple_id', $user->temple_id);
                    } elseif ($templeId) {
                        $query->where('temple_id', $templeId);
                    }
                    $data = $query->orderBy('created_at', 'asc')->get();
                    break;

                case 'collection':
                    // Total donation collected in a particular temple
                    $query = Donation::with(['temple']);
                    if ($user->isManager()) {
                        $query->where('temple_id', $user->temple_id);
                    } elseif ($templeId) {
                        $query->where('temple_id', $templeId);
                    }
                    $data = $query->selectRaw('temple_id, SUM(amount) as total_amount, COUNT(id) as donation_count')
                        ->groupBy('temple_id')
                        ->get();
                    break;

                case 'devotees':
                    $query = User::where('role', 'devotee')
                        ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
                    if ($user->isManager()) {
                        $query->where(function($q) use ($user) {
                            $q->whereHas('bookings', function($b) use ($user) {
                                $b->where('temple_id', $user->temple_id);
                            })->orWhereHas('donations', function($d) use ($user) {
                                $d->where('temple_id', $user->temple_id);
                            });
                        });
                    }
                    $data = $query->orderBy('created_at', 'asc')->get();
                    break;
            }
        }

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'report_type' => $reportType,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'data' => $data
            ]);
        }

        return view('admin.reports', compact('data', 'reportType', 'startDate', 'endDate', 'templeId', 'temples'));
    }
}
