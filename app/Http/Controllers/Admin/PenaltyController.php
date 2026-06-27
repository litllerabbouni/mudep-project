<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Penalty;
use Illuminate\Http\Request;

class PenaltyController extends Controller
{
    public function index(Request $request)
    {
        $query = Penalty::with(['member', 'recordedBy']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('member', function ($q) use ($s) {
                $like = "%{$s}%";
                $q->where('lastname', 'like', $like)
                    ->orWhere('firstname', 'like', $like)
                    ->orWhere('registration_number', 'like', $like)
                    ->orWhereRaw('CONCAT(firstname, " ", lastname) LIKE ?', [$like])
                    ->orWhereRaw('CONCAT(lastname, " ", firstname) LIKE ?', [$like]);
            });
        }

        if ($request->filled('from')) {
            $query->whereDate('date', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('date', '<=', $request->date('to'));
        }

        $penalties = $query->latest()->paginate(15)->withQueryString();

        return view('admin.penalties.index', compact('penalties'));
    }

    public function create()
    {
        $members = Member::orderBy('lastname')->orderBy('firstname')->get();

        return view('admin.penalties.create', compact('members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'reference' => 'nullable|string|max:50|unique:penalties,reference',
            'type' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['recorded_by'] = auth()->id();

        Penalty::create($validated);

        return redirect()->route('admin.penalties.index')->with('success', 'Pénalité enregistrée.');
    }

    public function show(Penalty $penalty)
    {
        $penalty->load(['member', 'recordedBy']);

        return view('admin.penalties.show', compact('penalty'));
    }

    public function edit(Penalty $penalty)
    {
        $members = Member::orderBy('lastname')->orderBy('firstname')->get();

        return view('admin.penalties.edit', compact('penalty', 'members'));
    }

    public function update(Request $request, Penalty $penalty)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'reference' => 'nullable|string|max:50|unique:penalties,reference,' . $penalty->id,
            'type' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $penalty->update($validated);

        return redirect()->route('admin.penalties.index')->with('success', 'Pénalité mise à jour.');
    }

    public function destroy(Penalty $penalty)
    {
        $penalty->delete();

        return redirect()->route('admin.penalties.index')->with('success', 'Pénalité supprimée.');
    }
}

