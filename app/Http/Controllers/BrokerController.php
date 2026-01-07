<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\CustomsCase;
use App\Models\Document;

class BrokerController extends Controller
{
    public function index(Request $request)
    {
        $query = CustomsCase::orderBy('id', 'asc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%")
                  ->orWhere('priority', 'like', "%{$search}%")
                  ->orWhereHas('vehicle', function ($vq) use ($search) {
                      $vq->where('plate_no', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $cases = $query->with('vehicle')->paginate(25);
        $all_cases = CustomsCase::orderBy('id')->get();
        return view('broker', compact('cases', 'all_cases'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'case_id' => 'required|exists:cases,id',
            'filename' => 'required|string',
            'category' => 'required|string',
            'pages' => 'required|integer|min:1',
        ]);

        $lastDoc = Document::orderBy('id', 'desc')->first();
        $num = $lastDoc ? (int)substr($lastDoc->id, 4) + 1 : 1;
        $id = 'doc-' . str_pad($num, 6, '0', STR_PAD_LEFT);

        Document::create([
            'id' => $id,
            'case_id' => $request->case_id,
            'filename' => $request->filename,
            'category' => $request->category,
            'pages' => $request->pages,
            'uploaded_by' => auth()->id(),
            'mime_type' => 'application/pdf',
        ]);

        return redirect('/broker')->with('success', 'Document added successfully');
    }
}
