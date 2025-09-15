<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Criterion;

class CriterionController extends Controller
{
    public function index()
    {
        $criteria = Criterion::all();
        return view('criteria.index', ['criteria' => $criteria]);
    }

    public function create()
    {
        return view('criteria.create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'description' => 'nullable|string',
                'default_weight' => 'nullable|numeric|min:0|max:1',
            ]);

            Criterion::create($validated);

            return redirect()->route('criteria')->with('success', 'Criterion created successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        }
    }

    public function edit(Criterion $criterion)
    {
        return view('criteria.edit', compact('criterion'));
    }

    public function update(Request $request, Criterion $criterion)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'default_weight' => 'nullable|numeric|min:0|max:1',
        ]);

        $criterion->update($validated);

        return redirect()->route('criteria.index')->with('success', 'Criterion updated successfully.');
    }

    public function destroy(Criterion $criterion)
    {
        $criterion->delete();
        return redirect()->route('criteria')->with('success', 'Criterion deleted successfully.');
    }
}
