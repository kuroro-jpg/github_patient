<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\Patient;
use App\Models\ChangeLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VisitController extends Controller
{
    public function store(Request $request, $id) {
        // Med Staff creates visit shell
        if (Auth::user()->role !== 'medical_staff') abort(403);

        $request->validate([
            'visit_date' => 'required|date',
            'attending_physician_id' => 'required|exists:users,id',
            'reason_for_visit' => 'required'
        ]);

        Visit::create([
            'patient_id' => $id,
            'attending_physician_id' => $request->attending_physician_id,
            'visit_date' => $request->visit_date,
            'reason_for_visit' => $request->reason_for_visit
        ]);
        
        // Log handled manually for simplicity in this example
        ChangeLog::create([
            'user_id' => Auth::id(), 'target_id' => $id, 'action_type' => 'ADD_VISIT', 'details' => 'New visit record created'
        ]);

        return back();
    }

    public function update(Request $request, $id) {
        // Physician only
        if (Auth::user()->role !== 'physician') abort(403);

        $visit = Visit::findOrFail($id);
        
        // Validation for physician inputs
        $data = $request->validate([
            'diagnosis' => 'nullable|string',
            'treatment_plan' => 'nullable|string',
            'prescription' => 'nullable|string',
            'follow_up_instructions' => 'nullable|string'
        ]);

        $visit->update($data);

        // Optional: Log this medical update
        ChangeLog::create([
            'user_id' => Auth::id(), 
            'target_id' => $visit->patient_id, 
            'action_type' => 'UPDATE_MED_RECORD', 
            'details' => 'Updated diagnosis/treatment for visit on ' . $visit->visit_date
        ]);
        
        return back()->with('success', 'Medical record updated.');
    }

    public function destroy($id) {
        if (Auth::user()->role !== 'medical_staff') abort(403, 'Only medical staff can delete visits.');

        $visit = Visit::findOrFail($id);
        $patientId = $visit->patient_id;
        
        $visit->delete();

        ChangeLog::create([
            'user_id' => Auth::id(), 
            'target_id' => $patientId, 
            'action_type' => 'DELETE_VISIT', 
            'details' => 'Deleted visit record dated ' . $visit->visit_date
        ]);

        return back()->with('success', 'Visit record deleted.');
    }
}