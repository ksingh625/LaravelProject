<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\EmergencyContact;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * REST API Controller
 * Returns JSON responses for all endpoints.
 */
class ApiController extends Controller
{
    /**
     * GET /api/incidents
     * Returns all non-anonymous incidents (public feed).
     */
    public function incidents(Request $request)
    {
        $query = Incident::where('is_anonymous', false)->with('user:id,name');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $incidents = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'success' => true,
            'data'    => $incidents,
        ], 200);
    }

    /**
     * GET /api/incidents/{id}
     * Returns a single incident.
     */
    public function showIncident($id)
    {
        $incident = Incident::with('user:id,name')->find($id);

        if (!$incident) {
            return response()->json(['success' => false, 'message' => 'Incident not found'], 404);
        }

        if ($incident->is_anonymous) {
            $incident->user = null; // Hide user for anonymous reports
        }

        return response()->json(['success' => true, 'data' => $incident], 200);
    }

    /**
     * GET /api/emergency-contacts
     * Returns all emergency contacts.
     */
    public function emergencyContacts()
    {
        $contacts = EmergencyContact::all();
        return response()->json(['success' => true, 'data' => $contacts], 200);
    }

    /**
     * GET /api/unsafe-zones
     * Returns location-wise incident count (Query Builder aggregation).
     */
    public function unsafeZones()
    {
        $zones = \DB::table('incidents')
            ->select('location', \DB::raw('count(*) as report_count'))
            ->groupBy('location')
            ->orderByDesc('report_count')
            ->get();

        return response()->json(['success' => true, 'data' => $zones], 200);
    }

    /**
     * GET /api/stats
     * Returns overall platform statistics.
     */
    public function stats()
    {
        $stats = [
            'total_incidents' => Incident::count(),
            'pending'         => Incident::where('status', 'pending')->count(),
            'resolved'        => Incident::where('status', 'resolved')->count(),
            'under_review'    => Incident::where('status', 'under_review')->count(),
            'total_users'     => User::where('role', 'student')->count(),
            'categories'      => \DB::table('incidents')
                ->select('category', \DB::raw('count(*) as total'))
                ->groupBy('category')
                ->get(),
        ];

        return response()->json(['success' => true, 'data' => $stats], 200);
    }
}
