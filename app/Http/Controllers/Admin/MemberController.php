<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMemberRequest;
use App\Http\Requests\Admin\UpdateMemberRequest;
use App\Models\Famille;
use App\Models\Member;
use App\Models\MemberCategory;
use App\Models\Ville;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::with(['ville.region', 'famille', 'category']);
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('lastname', 'like', "%{$s}%")
                    ->orWhere('firstname', 'like', "%{$s}%")
                    ->orWhere('registration_number', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $members = $query->latest()->paginate(15)->withQueryString();
        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        $villes = Ville::with('region')->orderBy('name')->get();
        $familles = Famille::orderBy('nom')->get();
        $categories = MemberCategory::orderBy('id')->get();
        return view('admin.members.create', compact('villes', 'familles', 'categories'));
    }

    public function store(StoreMemberRequest $request)
    {
        $validated = $request->validated();
        $validated['adhesion_validated_at'] = $validated['status'] === 'approved' ? now() : null;
        $validated['adhesion_validated_by'] = $validated['status'] === 'approved' ? auth()->id() : null;
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('members', 'public');
        } else {
            unset($validated['photo']);
        }
        Member::create($validated);
        return redirect()->route('admin.members.index')->with('success', 'Membre créé.');
    }

    public function show(Member $member)
    {
        $member->load(['ville.region', 'famille', 'category', 'cotisations']);
        return view('admin.members.show', compact('member'));
    }

    /**
     * Télécharger la fiche membre (infos + photo) en PDF.
     */
    public function downloadPdf(Member $member)
    {
        $member->load(['ville.region', 'famille', 'category', 'cotisations']);
        $photoDataUri = null;
        if ($member->photo && Storage::disk('public')->exists($member->photo)) {
            $mime = Storage::disk('public')->mimeType($member->photo) ?: 'image/jpeg';
            $photoDataUri = 'data:' . $mime . ';base64,' . base64_encode(Storage::disk('public')->get($member->photo));
        }
        $filename = 'fiche-membre-' . Str::slug($member->full_name) . '-' . $member->registration_number . '.pdf';
        $pdf = Pdf::loadView('admin.members.export-pdf', compact('member', 'photoDataUri'));
        return $pdf->download($filename);
    }

    /**
     * Télécharger la fiche membre (infos + photo) en DOC (Word).
     */
    public function downloadDoc(Member $member)
    {
        $member->load(['ville.region', 'famille', 'category', 'cotisations']);
        $photoDataUri = null;
        if ($member->photo && Storage::disk('public')->exists($member->photo)) {
            $mime = Storage::disk('public')->mimeType($member->photo) ?: 'image/jpeg';
            $photoDataUri = 'data:' . $mime . ';base64,' . base64_encode(Storage::disk('public')->get($member->photo));
        }
        $html = view('admin.members.export-doc', compact('member', 'photoDataUri'))->render();
        $filename = 'fiche-membre-' . Str::slug($member->full_name) . '-' . $member->registration_number . '.doc';
        return response($html, 200, [
            'Content-Type' => 'application/msword; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function edit(Member $member)
    {
        $villes = Ville::with('region')->orderBy('name')->get();
        $familles = Famille::orderBy('nom')->get();
        $categories = MemberCategory::orderBy('id')->get();
        $canEditContributionStartYear = ! $member->cotisations()->exists();
        return view('admin.members.edit', compact('member', 'villes', 'familles', 'categories', 'canEditContributionStartYear'));
    }

    public function update(UpdateMemberRequest $request, Member $member)
    {
        $validated = $request->validated();
        $validated['adhesion_validated_at'] = $validated['status'] === 'approved' ? ($member->adhesion_validated_at ?? now()) : null;
        $validated['adhesion_validated_by'] = $validated['status'] === 'approved' ? ($member->adhesion_validated_by ?? auth()->id()) : null;
        if ($member->cotisations()->exists()) {
            unset($validated['contribution_start_year']);
        }
        if ($request->hasFile('photo')) {
            if ($member->photo) {
                Storage::disk('public')->delete($member->photo);
            }
            $validated['photo'] = $request->file('photo')->store('members', 'public');
        } else {
            unset($validated['photo']);
        }
        $member->update($validated);
        return redirect()->route('admin.members.index')->with('success', 'Membre mis à jour.');
    }

    public function destroy(Member $member)
    {
        if ($member->user) {
            return redirect()->back()->with('error', 'Impossible de supprimer : ce membre a un compte utilisateur.');
        }
        $member->delete();
        return redirect()->route('admin.members.index')->with('success', 'Membre supprimé.');
    }

    /**
     * Retourne en JSON l'année de début de cotisation et le montant par an pour le formulaire de cotisation.
     */
    public function cotisationInfo(Member $member)
    {
        $member->load('category');
        return response()->json([
            'annee_debut' => $member->getProchaineAnneeCotisation(),
            'montant_par_an' => $member->category && $member->category->annual_fee !== null
                ? (float) $member->category->annual_fee
                : null,
        ]);
    }
}
