<?php

namespace App\Http\Controllers;

use App\Models\Inspection;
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
            'comments' => 'nullable|string',
            'justifications' => 'nullable|string',
        ]);

        $inspection = Inspection::findOrFail($id);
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

        $case->status = $decisions[$request->decision];
        $case->save();

        return redirect('/inspector')->with('success', 'Decision saved!');
    }
}
