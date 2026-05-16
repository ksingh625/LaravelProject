<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\EmergencyContact;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Student dashboard - shows their own incidents.
     */
    public function index()
    {
        $user = Auth::user();

        // Eloquent ORM - fetch logged-in user's incidents
        $myIncidents = Incident::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Query Builder aggregation - incidents by category count for student
        $categoryCounts = DB::table('incidents')
            ->select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $totalReports     = Incident::where('user_id', $user->id)->count();
        $pendingReports   = Incident::where('user_id', $user->id)->where('status', 'pending')->count();
        $resolvedReports  = Incident::where('user_id', $user->id)->where('status', 'resolved')->count();

        return view('dashboard.student', compact(
            'myIncidents', 'categoryCounts', 'totalReports', 'pendingReports', 'resolvedReports'
        ));
    }

    /**
     * Admin dashboard - shows all incidents, user stats.
     */
    public function adminDashboard()
    {
        // Query Builder - aggregate data for admin overview
        $totalIncidents   = DB::table('incidents')->count();
        $pendingCount     = DB::table('incidents')->where('status', 'pending')->count();
        $resolvedCount    = DB::table('incidents')->where('status', 'resolved')->count();
        $totalUsers       = DB::table('users')->where('role', 'student')->count();

        // All incidents for admin table
        $incidents = Incident::with('user')->orderBy('created_at', 'desc')->paginate(10);

        return view('dashboard.admin', compact(
            'totalIncidents', 'pendingCount', 'resolvedCount', 'totalUsers', 'incidents'
        ));
    }

    /**
     * Unsafe Zone Monitoring - Query Builder aggregation.
     * Groups incidents by location and counts them.
     */
    public function unsafeZones()
    {
        // Query Builder: find locations with most reports
        $unsafeZones = DB::table('incidents')
            ->select('location', DB::raw('count(*) as report_count'))
            ->groupBy('location')
            ->orderByDesc('report_count')
            ->get();

        // Most reported category per zone
        $categoryByZone = DB::table('incidents')
            ->select('location', 'category', DB::raw('count(*) as cnt'))
            ->groupBy('location', 'category')
            ->orderByDesc('cnt')
            ->get();

        return view('dashboard.unsafe_zones', compact('unsafeZones', 'categoryByZone'));
    }

    /**
     * Emergency Contacts page.
     */
    public function emergencyContacts()
    {
        $contacts = EmergencyContact::orderBy('title')->get();
        return view('dashboard.emergency_contacts', compact('contacts'));
    }

    /**
     * Admin: manage users.
     */
    public function manageUsers()
    {
        $users = User::where('role', 'student')->orderBy('name')->paginate(15);
        return view('admin.users', compact('users'));
    }

    /**
     * Admin: delete a user.
     */
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot delete admin accounts.');
        }
        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }
}
