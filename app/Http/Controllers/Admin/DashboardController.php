<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Activity;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMembers = User::count();
        $totalRevenue = Payment::sum('amount');
        $totalActivities = Activity::count();
        $recentPayments = Payment::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalMembers',
            'totalRevenue',
            'totalActivities',
            'recentPayments'
        ));
    }

    public function members()
    {
        $members = User::with('membership')->paginate(10);
        return view('admin.members.index', compact('members'));
    }

    public function activities()
    {
        $activities = Activity::paginate(10);
        return view('admin.activities.index', compact('activities'));
    }

    public function payments()
    {
        $payments = Payment::with('user')->latest()->paginate(10);
        return view('admin.payments.index', compact('payments'));
    }

    public function reports()
    {
        return view('admin.reports.index');
    }
} 