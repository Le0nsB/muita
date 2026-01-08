<?php

namespace App\Http\Controllers;

use App\Models\Inspection;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class InspectorController extends Controller
{
    public function index()
    {
        $inspectorId = auth()->id();

        $inspections = Inspection::where('assigned_to', $inspectorId)
            ->whereHas('case', function ($query) {
                $query->whereNotIn('status', ['released', 'closed']);
            })
            ->get();

        return view('inspector.index', compact('inspections'));
    }

    public function decision(Request $request, $id)
    {
        $request->validate([
            'decision' => 'required|in:released,hold,reject',
            'comments' => 'nullable|string|max:1000',
            'justifications' => 'nullable|string|max:1000',
        ], [
            'decision.required' => 'Please select a decision.',
            'decision.in' => 'Invalid decision type.',
            'comments.max' => 'Comments cannot exceed 1000 characters.',
            'justifications.max' => 'Justifications cannot exceed 1000 characters.',
        ]);

        $inspection = Inspection::findOrFail($id);
     
        if ($inspection->assigned_to !== auth()->id()) {
            return redirect('/inspector')->withErrors('You are not assigned to this inspection.');
        }
        
        if ($inspection->end_ts) {
            return redirect('/inspector')->withErrors('This inspection has already been completed.');
        }
        
        $case = $inspection->case;

        $decisions = [
            'released' => 'released',
            'hold' => 'on_hold',
            'reject' => 'closed',
        ];

        $inspection->update([
            'decision' => $request->decision,
            'comments' => $request->comments,
            'justifications' => $request->justifications,
            'end_ts' => now(),
        ]);

        $oldStatus = $case->status;
        $case->status = $decisions[$request->decision];
        $case->save();

        AuditLog::log('decision_made', Inspection::class, $inspection->id, [
            'decision' => $request->decision,
            'case_id' => $case->id,
            'has_comments' => !empty($request->comments),
            'has_justifications' => !empty($request->justifications),
        ]);

        AuditLog::log('status_changed', 'CustomsCase', $case->id, [
            'old_status' => $oldStatus,
            'new_status' => $case->status,
            'reason' => 'Inspector decision: ' . $request->decision,
        ]);

        return redirect('/inspector')->with('success', 'Decision saved!');
    }
}
