<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alternative;

class AlternativeController extends Controller
{
    public function index()
    {
        $alternatives = Alternative::all();
        return view('alternatives.index', ['alternatives' => $alternatives]);
    }

    public function store(Request $request)
    {
        
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'nutrition_score' => 'nullable|numeric|min:0',
            ]);
    
            Alternative::create($validated);
    
            return redirect()->route('alternatives')->with('success', 'Alternative added successfully!');
           
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        }
    }

    public function destroy(Alternative $alternative)
    {
        $alternative->delete();
        return redirect()->route('alternatives')->with('success', 'Alternative deleted successfully.');
    }
}
