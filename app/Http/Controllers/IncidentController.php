<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Mail\IncidentReportedMail;
use App\Mail\AdminAlertMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class IncidentController extends Controller
{
    /**
     * Display a listing of incidents (with filter support).
     * Query Builder is used for filtering.
     */
    public function index(Request $request)
    {
        $query = Incident::with('user');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Search by location or title
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%');
            });
        }

        $incidents = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('incidents.index', compact('incidents'));
    }

    /** Show form to create a new incident report */
    public function create()
    {
        return view('incidents.create');
    }

    /**
     * Store a newly created incident.
     * Demonstrates: Validation, File Upload, Eloquent ORM, Email.
     */
    public function store(Request $request)
    {
        // Validation rules
        $validated = $request->validate([
            'title'              => 'required|string|max:255|min:5',
            'description'        => 'required|string|min:20',
            'category'           => 'required|in:harassment,stalking,assault,unsafe_area,suspicious_activity,other',
            'location'           => 'required|string|max:255',
            'incident_datetime'  => 'required|date|before_or_equal:now',
            'image'              => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_anonymous'       => 'nullable|boolean',
        ], [
            'title.required'            => __('messages.field_required'),
            'title.min'                 => __('messages.title_min'),
            'description.required'      => __('messages.field_required'),
            'description.min'           => __('messages.desc_min'),
            'category.required'         => __('messages.field_required'),
            'location.required'         => __('messages.field_required'),
            'incident_datetime.required'=> __('messages.field_required'),
            'incident_datetime.before_or_equal' => __('messages.datetime_future'),
            'image.image'               => __('messages.image_invalid'),
            'image.max'                 => __('messages.image_size'),
        ]);

        // File upload handling
        $imagePath = null;
        if ($request->hasFile('image')) {
            // Store in storage/app/public/incidents
            $imagePath = $request->file('image')->store('incidents', 'public');
        }

        // Eloquent ORM - create incident
        $incident = Incident::create([
            'title'             => $validated['title'],
            'description'       => $validated['description'],
            'category'          => $validated['category'],
            'location'          => $validated['location'],
            'incident_datetime' => $validated['incident_datetime'],
            'image'             => $imagePath,
            'is_anonymous'      => $request->boolean('is_anonymous'),
            'user_id'           => Auth::id(),
            'status'            => 'pending',
        ]);

        // Send confirmation email to user
        try {
            Mail::to(Auth::user()->email)->send(new IncidentReportedMail($incident, Auth::user()));
        } catch (\Exception $e) { /* silent fail */ }

        // Send alert email to admin
        try {
            $adminEmail = \App\Models\User::where('role', 'admin')->value('email');
            if ($adminEmail) {
                Mail::to($adminEmail)->send(new AdminAlertMail($incident));
            }
        } catch (\Exception $e) { /* silent fail */ }

        return redirect()->route('incidents.index')->with('success', __('messages.incident_created'));
    }

    /** Show a single incident */
    public function show(Incident $incident)
    {
        // Students can only view their own incidents
        if (!Auth::user()->isAdmin() && $incident->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }
        return view('incidents.show', compact('incident'));
    }

    /** Show edit form */
    public function edit(Incident $incident)
    {
        if (!Auth::user()->isAdmin() && $incident->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }
        return view('incidents.edit', compact('incident'));
    }

    /** Update incident */
    public function update(Request $request, Incident $incident)
    {
        if (!Auth::user()->isAdmin() && $incident->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'title'             => 'required|string|max:255|min:5',
            'description'       => 'required|string|min:20',
            'category'          => 'required|in:harassment,stalking,assault,unsafe_area,suspicious_activity,other',
            'location'          => 'required|string|max:255',
            'incident_datetime' => 'required|date|before_or_equal:now',
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle new image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($incident->image) {
                Storage::disk('public')->delete($incident->image);
            }
            $validated['image'] = $request->file('image')->store('incidents', 'public');
        } else {
            $validated['image'] = $incident->image;
        }

        $incident->update($validated);

        return redirect()->route('incidents.show', $incident)->with('success', __('messages.incident_updated'));
    }

    /** Admin: update just the status */
    public function updateStatus(Request $request, Incident $incident)
    {
        $request->validate(['status' => 'required|in:pending,under_review,resolved,dismissed']);
        $incident->update(['status' => $request->status]);
        return back()->with('success', 'Status updated successfully.');
    }

    /** Delete incident */
    public function destroy(Incident $incident)
    {
        if (!Auth::user()->isAdmin() && $incident->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // Delete associated image
        if ($incident->image) {
            Storage::disk('public')->delete($incident->image);
        }

        $incident->delete();
        return redirect()->route('incidents.index')->with('success', __('messages.incident_deleted'));
    }
}
