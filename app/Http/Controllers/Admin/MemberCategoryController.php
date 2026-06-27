<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cotisation;
use App\Models\MemberCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MemberCategoryController extends Controller
{
    public function index()
    {
        $memberCategories = MemberCategory::orderBy('annual_fee')->paginate(15);
        return view('admin.member-categories.index', compact('memberCategories'));
    }

    public function create()
    {
        return view('admin.member-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'annual_fee' => 'required|numeric|min:0',
        ]);
        $validated['slug'] = Str::slug($validated['name']);
        MemberCategory::create($validated);
        return redirect()->route('admin.member-categories.index')->with('success', 'Catégorie créée.');
    }

    public function show(MemberCategory $member_category)
    {
        $member_category->loadCount('members');
        $member_category->load(['members' => function ($query) {
            $query->withSum(
                ['cotisations as total_cotisations' => fn ($q) => $q->where('statut', Cotisation::STATUT_VALIDE)],
                'montant'
            )->orderBy('lastname')->orderBy('firstname');
        }]);
        $totalCotisationsCategory = $member_category->members->sum(fn ($m) => (float) ($m->total_cotisations ?? 0));
        return view('admin.member-categories.show', compact('member_category', 'totalCotisationsCategory'));
    }

    public function edit(MemberCategory $member_category)
    {
        return view('admin.member-categories.edit', compact('member_category'));
    }

    public function update(Request $request, MemberCategory $member_category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'annual_fee' => 'required|numeric|min:0',
        ]);
        $validated['slug'] = Str::slug($validated['name']);
        $member_category->update($validated);
        return redirect()->route('admin.member-categories.index')->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(MemberCategory $member_category)
    {
        if ($member_category->members()->exists()) {
            return redirect()->back()->with('error', 'Impossible : des membres sont dans cette catégorie.');
        }
        $member_category->delete();
        return redirect()->route('admin.member-categories.index')->with('success', 'Catégorie supprimée.');
    }
}
