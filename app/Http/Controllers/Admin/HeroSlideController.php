<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSlideController extends Controller
{
    public function index()
    {
        $slides = HeroSlide::ordered()->paginate(10);
        return view('admin.hero-slides.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.hero-slides.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|max:2048',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:500',
            'order' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);
        $validated['order'] = $validated['order'] ?? HeroSlide::max('order') + 1;
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('hero-slides', 'public');
        }
        HeroSlide::create($validated);
        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide créé.');
    }

    public function edit(HeroSlide $hero_slide)
    {
        return view('admin.hero-slides.edit', compact('hero_slide'));
    }

    public function update(Request $request, HeroSlide $hero_slide)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|max:2048',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:500',
            'order' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);
        if ($request->hasFile('image')) {
            if ($hero_slide->image) {
                Storage::disk('public')->delete($hero_slide->image);
            }
            $validated['image'] = $request->file('image')->store('hero-slides', 'public');
        } else {
            unset($validated['image']);
        }
        $hero_slide->update($validated);
        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide mis à jour.');
    }

    public function destroy(HeroSlide $hero_slide)
    {
        if ($hero_slide->image) {
            Storage::disk('public')->delete($hero_slide->image);
        }
        $hero_slide->delete();
        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide supprimé.');
    }
}
