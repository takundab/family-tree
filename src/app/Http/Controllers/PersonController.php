<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class PersonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $people = Person::with(['father', 'mother', 'spouse', 'childrenAsFather', 'childrenAsMother'])
            ->get()
            ->map(function ($person) {
                return [
                    'id' => $person->id,
                    'first_name' => $person->first_name,
                    'last_name' => $person->last_name,
                    'full_name' => $person->full_name,
                    'date_of_birth' => $person->date_of_birth?->format('Y-m-d'),
                    'gender' => $person->gender,
                    'photo' => $person->photo ? Storage::url($person->photo) : null,
                    'father_id' => $person->father_id,
                    'mother_id' => $person->mother_id,
                    'spouse_id' => $person->spouse_id,
                    'father' => $person->father ? ['id' => $person->father->id, 'full_name' => $person->father->full_name] : null,
                    'mother' => $person->mother ? ['id' => $person->mother->id, 'full_name' => $person->mother->full_name] : null,
                    'spouse' => $person->spouse ? [
                        'id' => $person->spouse->id,
                        'full_name' => $person->spouse->full_name,
                        'gender' => $person->spouse->gender,
                        'date_of_birth' => $person->spouse->date_of_birth?->format('Y-m-d'),
                        'photo' => $person->spouse->photo ? Storage::url($person->spouse->photo) : null,
                    ] : null,
                    'children_as_father' => $person->childrenAsFather->map(fn($c) => ['id' => $c->id, 'full_name' => $c->full_name]),
                    'children_as_mother' => $person->childrenAsMother->map(fn($c) => ['id' => $c->id, 'full_name' => $c->full_name]),
                ];
            });

        return Inertia::render('FamilyTree/Index', [
            'people' => $people,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $people = Person::orderBy('first_name')->get()->map(fn($p) => [
            'id' => $p->id,
            'full_name' => $p->full_name,
        ]);

        return Inertia::render('FamilyTree/Create', [
            'people' => $people,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'photo' => 'nullable|image|max:2048',
            'father_id' => 'nullable|exists:people,id',
            'mother_id' => 'nullable|exists:people,id',
            'spouse_id' => 'nullable|exists:people,id',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('photos', 'public');
        }

        Person::create($validated);

        return redirect()->route('family-tree')->with('success', 'Person added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $person = Person::findOrFail($id);
        $people = Person::orderBy('first_name')->get()->map(fn($p) => [
            'id' => $p->id,
            'full_name' => $p->full_name,
        ]);

        return Inertia::render('FamilyTree/Edit', [
            'person' => [
                'id' => $person->id,
                'first_name' => $person->first_name,
                'last_name' => $person->last_name,
                'date_of_birth' => $person->date_of_birth?->format('Y-m-d'),
                'gender' => $person->gender,
                'photo' => $person->photo ? Storage::url($person->photo) : null,
                'father_id' => $person->father_id,
                'mother_id' => $person->mother_id,
                'spouse_id' => $person->spouse_id,
            ],
            'people' => $people,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $person = Person::findOrFail($id);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'photo' => 'nullable|image|max:2048',
            'father_id' => 'nullable|exists:people,id',
            'mother_id' => 'nullable|exists:people,id',
            'spouse_id' => 'nullable|exists:people,id',
        ]);

        if ($request->hasFile('photo')) {
            if ($person->photo) {
                Storage::disk('public')->delete($person->photo);
            }
            $validated['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $person->update($validated);

        return redirect()->route('family-tree')->with('success', 'Person updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $person = Person::findOrFail($id);

        if ($person->photo) {
            Storage::disk('public')->delete($person->photo);
        }

        $person->delete();

        return redirect()->route('family-tree')->with('success', 'Person deleted successfully.');
    }
}
