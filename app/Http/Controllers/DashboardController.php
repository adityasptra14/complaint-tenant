<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Complaint::with(['unit', 'category', 'tenant', 'technician']);

        if ($user->can('complaints.view_all')) {
            // Admin melihat semua tiket
        } elseif ($user->can('complaints.view_assigned')) {
            $query->where('technician_id', $user->id);
        } else {
            $query->where('tenant_id', $user->id);
        }

        $stats = [
            'total' => (clone $query)->count(),
            'open' => (clone $query)->where('status', 'open')->count(),
            'in_progress' => (clone $query)->where('status', 'in_progress')->count(),
            'resolved' => (clone $query)->whereIn('status', ['resolved', 'closed'])->count(),
        ];

        $recentComplaints = $query->latest()->take(5)->get();

        $masterStats = [
            'units' => Unit::count(),
            'users' => User::count(),
        ];

        return view('dashboard', compact('stats', 'recentComplaints', 'masterStats'));
    }
}
