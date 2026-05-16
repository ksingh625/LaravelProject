<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\EmergencyContact;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $myIncidents = Incident::where('user_id', $user->id)->orderBy('created_at', 'desc')->take(6)->get();

        $startOfMonth     = now()->copy()->startOfMonth();
        $endOfMonth       = now()->copy()->endOfMonth();
        $startOfLastMonth = now()->copy()->subMonth()->startOfMonth();
        $endOfLastMonth   = now()->copy()->subMonth()->endOfMonth();

        $totalReports    = Incident::where('user_id', $user->id)->count();
        $pendingReports  = Incident::where('user_id', $user->id)->where('status', 'pending')->count();
        $resolvedReports = Incident::where('user_id', $user->id)->where('status', 'resolved')->count();
        $underReview     = Incident::where('user_id', $user->id)->where('status', 'under_review')->count();

        $resolvedThisMonth = Incident::where('user_id', $user->id)->where('status', 'resolved')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();
        $totalThisMonth    = Incident::where('user_id', $user->id)->whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();
        $resolvedLastMonth = Incident::where('user_id', $user->id)->where('status', 'resolved')->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $totalLastMonth    = Incident::where('user_id', $user->id)->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();

        $resolvedDiff = $resolvedThisMonth - $resolvedLastMonth;
        $totalDiff    = $totalThisMonth - $totalLastMonth;
        $avgScore     = $totalReports > 0 ? round(($resolvedReports / $totalReports) * 100) : 0;
        $avgScoreLast = $totalLastMonth > 0 ? round(($resolvedLastMonth / $totalLastMonth) * 100) : 0;
        $scoreDiff    = $avgScore - $avgScoreLast;

        $chartData = collect(range(11, 0))->map(function ($i) use ($user) {
            $date = now()->subMonths($i);
            $count = Incident::where('user_id', $user->id)
                ->whereYear('incident_datetime', $date->year)
                ->whereMonth('incident_datetime', $date->month)
                ->count();
            return ['month' => substr($date->format('M'), 0, 1), 'fullMonth' => $date->format('F Y'), 'count' => $count];
        });

        $startOfWeek = now()->copy()->startOfWeek(Carbon::MONDAY);
        $weekData = collect(range(0, 6))->map(function ($i) use ($user, $startOfWeek) {
            $day = $startOfWeek->copy()->addDays($i);
            $count = Incident::where('user_id', $user->id)->whereDate('incident_datetime', $day->toDateString())->count();
            return ['day' => $day->format('D'), 'date' => $day->format('j'), 'fullDate' => $day->format('d M'), 'count' => $count, 'isToday' => $day->isToday()];
        });

        $casesThisWeek = $weekData->sum('count');
        $casesLastWeek = Incident::where('user_id', $user->id)
            ->whereBetween('incident_datetime', [$startOfWeek->copy()->subWeek(), $startOfWeek->copy()->subWeek()->endOfWeek(Carbon::SUNDAY)])
            ->count();
        $weekDiff      = $casesThisWeek - $casesLastWeek;

        $scheduleDates = collect(range(0, 6))->map(fn($i) => $startOfWeek->copy()->addDays($i));

        return view('dashboard.student', compact(
            'myIncidents', 'totalReports', 'pendingReports', 'resolvedReports', 'underReview',
            'chartData', 'scheduleDates', 'resolvedDiff', 'totalDiff', 'avgScore', 'scoreDiff',
            'weekData', 'casesThisWeek', 'casesLastWeek', 'weekDiff'
        ));
    }

    public function adminDashboard()
    {
        // ── Summary stats ──────────────────────────────────────────────
        $totalIncidents  = Incident::count();
        $pendingCount    = Incident::where('status', 'pending')->count();
        $resolvedCount   = Incident::where('status', 'resolved')->count();
        $underReviewCount= Incident::where('status', 'under_review')->count();
        $totalUsers      = User::where('role', 'student')->count();

        $startOfMonth     = now()->copy()->startOfMonth();
        $endOfMonth       = now()->copy()->endOfMonth();
        $startOfLastMonth = now()->copy()->subMonth()->startOfMonth();
        $endOfLastMonth   = now()->copy()->subMonth()->endOfMonth();

        $thisMonthTotal = Incident::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();
        $lastMonthTotal = Incident::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $monthDiff      = $thisMonthTotal - $lastMonthTotal;

        // ── 12-month incident trend ────────────────────────────────────
        $monthlyTrend = collect(range(11, 0))->map(function ($i) {
            $date = now()->subMonths($i);
            return [
                'month'     => $date->format('M'),
                'fullMonth' => $date->format('F Y'),
                'total'     => Incident::whereYear('incident_datetime', $date->year)->whereMonth('incident_datetime', $date->month)->count(),
                'resolved'  => Incident::where('status', 'resolved')->whereYear('incident_datetime', $date->year)->whereMonth('incident_datetime', $date->month)->count(),
            ];
        });

        // ── Category breakdown ─────────────────────────────────────────
        $categoryData = DB::table('incidents')
            ->select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->orderByDesc('count')
            ->get();

        // ── Status distribution ────────────────────────────────────────
        $statusData = [
            ['label' => 'Pending',      'count' => $pendingCount,     'key' => 'pending'],
            ['label' => 'Under Review', 'count' => $underReviewCount, 'key' => 'under_review'],
            ['label' => 'Resolved',     'count' => $resolvedCount,    'key' => 'resolved'],
            ['label' => 'Dismissed',    'count' => Incident::where('status', 'dismissed')->count(), 'key' => 'dismissed'],
        ];

        // ── Top unsafe locations ───────────────────────────────────────
        $topLocations = DB::table('incidents')
            ->select('location', DB::raw('count(*) as count'))
            ->groupBy('location')
            ->orderByDesc('count')
            ->take(5)
            ->get();

        // ── Weekly trend (this week, admin-wide) ───────────────────────
        $startOfWeek = now()->copy()->startOfWeek(Carbon::MONDAY);
        $adminWeekData = collect(range(0, 6))->map(function ($i) use ($startOfWeek) {
            $day = $startOfWeek->copy()->addDays($i);
            return [
                'day'     => $day->format('D'),
                'fullDate'=> $day->format('d M'),
                'count'   => Incident::whereDate('incident_datetime', $day->toDateString())->count(),
                'isToday' => $day->isToday(),
            ];
        });

        // ── Recent incidents table ─────────────────────────────────────
        $incidents = Incident::with('user')->orderBy('created_at', 'desc')->paginate(8);

        return view('dashboard.admin', compact(
            'totalIncidents', 'pendingCount', 'resolvedCount', 'underReviewCount',
            'totalUsers', 'monthDiff', 'thisMonthTotal',
            'monthlyTrend', 'categoryData', 'statusData', 'topLocations',
            'adminWeekData', 'incidents'
        ));
    }

    public function unsafeZones()
    {
        $unsafeZones = DB::table('incidents')
            ->select('location', DB::raw('count(*) as report_count'))
            ->groupBy('location')->orderByDesc('report_count')->get();

        $categoryByZone = DB::table('incidents')
            ->select('location', 'category', DB::raw('count(*) as cnt'))
            ->groupBy('location', 'category')->orderByDesc('cnt')->get();

        return view('dashboard.unsafe_zones', compact('unsafeZones', 'categoryByZone'));
    }

    public function emergencyContacts()
    {
        $contacts = EmergencyContact::orderBy('title')->get();
        return view('dashboard.emergency_contacts', compact('contacts'));
    }

    public function manageUsers()
    {
        $users = User::where('role', 'student')->orderBy('name')->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        if ($user->isAdmin()) return back()->with('error', 'Cannot delete admin accounts.');
        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }
}
