<?php

namespace App\Http\Controllers;

use App\Models\Contractor;
use Illuminate\Http\Request;

class ContractorController extends Controller
{
    public function index()
    {
        $contractors = Contractor::select('contractor_code', 'legal_name')->get();
        return view('contractors.index', compact('contractors'));
    }

    public function show(Contractor $contractor)
    {
        return view('contractors.show', compact('contractor'));
    }

public function create()
{
    return view('contractors.create');
}


public function store(Request $request)
{
    $request->validate([
        'contractor_code' => 'required|unique:contractors,contractor_code',
        'legal_name' => 'required',
        'trade' => 'required|in:general,electrical,plumbing,hvac,carpentry,concrete,roofing,landscaping,other',
        'country' => 'required|size:2',
    ]);

    Contractor::create($request->all());

    return redirect()->route('contractors.index')->with('success', 'Aannemer toegevoegd!');
}
public function edit(Contractor $contractor)
{
    return view('contractors.edit', compact('contractor'));
}

public function update(Request $request, Contractor $contractor)
{
    $request->validate([
        'contractor_code' => 'required|unique:contractors,contractor_code,' . $contractor->id,
        'legal_name' => 'required',
        'trade' => 'required|in:general,electrical,plumbing,hvac,carpentry,concrete,roofing,landscaping,other',
        'country' => 'required|size:2',
    ]);

    $contractor->update($request->all());

    return redirect()->route('contractors.show', $contractor)->with('success', 'Aannemer bijgewerkt!');
}
public function destroy(Contractor $contractor)
{
    $contractor->delete();
    return redirect()->route('contractors.index')->with('success', 'Aannemer verwijderd!');
}


}
