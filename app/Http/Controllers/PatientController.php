<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\MedicalHistory;
use App\Models\ChangeLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PatientController extends Controller
{
    // Helper for logging
    private function logChange($patientId, $action, $details) {
        ChangeLog::create([
            'user_id' => Auth::id(),
            'target_id' => $patientId,
            'action_type' => $action,
            'details' => $details
        ]);
    }

    public function index(Request $request) {
        $query = Patient::query();
        $user = Auth::user();

        // Business Rule: Physicians only see patients assigned to them (via visits)
        if ($user->role === 'physician') {
            $query->whereHas('visits', function($q) use ($user) {
                $q->where('attending_physician_id', $user->id);
            });
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('first_name', 'like', "%$search%")
              ->orWhere('last_name', 'like', "%$search%")
              ->orWhere('unique_patient_id', 'like', "%$search%");
        }
        
        if ($request->has('gender') && $request->gender) {
            $query->where('gender', $request->gender);
        }

        // Archived filter
        if (!$request->has('show_archived') || $request->show_archived != 'true') {
            $query->where('status', '!=', 'archived'); // Exclude archived records by default
        }

    // Use paginate() to ensure the result is paginated
        $patients = $query->orderBy('status', 'asc')->latest()->paginate(10);

        return view('patients.dashboard', compact('patients'));
    }

    public function create() {
        // Business Rule: Medical Staff only
        if (Auth::user()->role !== 'medical_staff') abort(403);
        return view('patients.create');
    }

    public function store(Request $request) {
        if (Auth::user()->role !== 'medical_staff') abort(403);

        $data = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'dob' => 'required|date',
            'contact_number' => 'required',
            'address' => 'required',
            'next_of_kin_name' => 'required',
            'next_of_kin_contact' => 'required',
            'gender' => 'required',
        ]);

        $existingPatient = Patient::where('first_name', $data['first_name'])
            ->where('last_name', $data['last_name'])
            ->where('dob', $data['dob'])
            ->where('gender', $data['gender'])
            ->first();

        if ($existingPatient) {
            if ($existingPatient->status === 'archived') {
            // Restore the archived patient
            $existingPatient->update(['status' => 'active']);
            $this->logChange($existingPatient->id, 'RESTORE', 'Restored archived patient profile');
            return redirect()->route('patients.show', $existingPatient->id)
                ->with('success', 'Archived patient restored successfully.');
        } else {
            // Prevent duplicate entry
            return back()->withErrors(['error' => 'A patient with the same demographic information already exists.']);
        }
    }

        // System Rule: Unique ID & Cannot be reused (Simple generator)
        $data['unique_patient_id'] = 'PID-' . strtoupper(Str::random(6)) . '-' . date('Y');
        
        $patient = Patient::create($data);
        $this->logChange($patient->id, 'CREATE_PROFILE', 'Created new patient profile');

        return redirect()->route('patients.show', $patient->id) 
            ->with('success', 'New patient profile created successfully.');
    }

    public function show($id) {
        $patient = Patient::with(['visits.physician', 'medicalHistories.user'])->findOrFail($id);
        $physicians = User::where('role', 'physician')->get();
        return view('patients.show', compact('patient', 'physicians'));
    }

    public function edit($id) {

        // FIX: Explicitly block physicians from accessing the edit form
        if (Auth::user()->role === 'physician') {
            abort(403, 'Physicians are not authorized to edit patient demographics.');
        }

        $patient = Patient::findOrFail($id);
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, $id) {
        $patient = Patient::findOrFail($id);
        $user = Auth::user();

        $details = "";

        // Admin Rule: Can update contact/next-of-kin
        if ($user->role === 'admin' || $user->role === 'sys_admin') {
            $data = $request->validate([
                'contact_number' => 'required',
                'address' => 'required',
                'next_of_kin_name' => 'required',
                'next_of_kin_contact' => 'required',
            ]);
            $patient->update($data);
            $details = "Updated contact details";
        } 
        // Med Staff Rule: Can update demographics (in practice)
        elseif ($user->role === 'medical_staff') {
             $data = $request->validate([
                'first_name' => 'required', 'last_name' => 'required',
                'dob' => 'required', 'contact_number' => 'required',
                'address' => 'required', 'next_of_kin_name' => 'required',
                'next_of_kin_contact' => 'required',
            ]);
            $patient->update($data);
            $details = "Updated demographics";
        } else {
            abort(403, "Unauthorized to edit demographics");
        }

        $this->logChange($patient->id, 'UPDATE_PROFILE', $details);
        return redirect()->route('patients.show', $patient->id);
    }

    public function archive($id) {
        if (Auth::user()->role !== 'medical_staff') abort(403);
        $patient = Patient::findOrFail($id);
        $patient->update(['status' => 'archived']);
        $this->logChange($patient->id, 'ARCHIVE', 'Archived patient profile');
        return back();
    }

    public function addHistory(Request $request, $id) {
        // Med Staff or Physician
        if (!in_array(Auth::user()->role, ['medical_staff', 'physician'])) abort(403);

        $request->validate(['condition_name' => 'required']);
        
        MedicalHistory::create([
            'patient_id' => $id,
            'condition_name' => $request->condition_name,
            'notes' => $request->notes,
            'updated_by' => Auth::id()
        ]);
        
        $this->logChange($id, 'UPDATE_HISTORY', "Added condition: {$request->condition_name}");
        return back();
    }

    public function printSummary(Request $request, $id) {
        $user = Auth::user();

        // Med Staff or Admin
        if (!in_array(Auth::user()->role, ['medical_staff', 'admin'])) abort(403, 'Unauthorized to print records.');
        
        $patient = Patient::with(['visits.physician', 'medicalHistories'])->findOrFail($id);

        // Business Rule Logic:
        // 1. Medical Staff: Can see sensitive notes ONLY if 'sensitive' param is present (authorized).
        // 2. Admins: NEVER see sensitive notes (System Rule).
        $showSensitive = false;

        if ($user->role === 'medical_staff') {
            $showSensitive = $request->has('sensitive'); 
        }

        return view('patients.print', compact('patient', 'showSensitive'));
    }
    
    public function logs() {
        if (Auth::user()->role !== 'sys_admin') abort(403);
        $logs = ChangeLog::with(['user'])->latest()->paginate(20);
        return view('admin.logs', compact('logs'));
    }
}