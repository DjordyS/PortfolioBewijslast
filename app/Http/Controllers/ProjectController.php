<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::select('project_code', 'name')->get();
        return view('projects.index', compact('projects'));
    }

    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }

    public function create()
{
    return view('projects.create');
}

public function store(Request $request)
{

    $request->validate([
        'project_code' => 'required|unique:projects,project_code',
        'name' => 'required',
        'status' => 'required|in:planned,active,on_hold,completed,cancelled',
        'start_date' => 'required|date',
    ]);


    Project::create($request->all());


    return redirect()->route('projects.index')->with('success', 'Project toegevoegd!');
}

public function edit(Project $project)
{
    return view('projects.edit', compact('project'));
}

public function update(Request $request, Project $project)
{
    $request->validate([
        'project_code' => 'required|unique:projects,project_code,' . $project->id,
        'name' => 'required',
        'status' => 'required|in:planned,active,on_hold,completed,cancelled',
        'start_date' => 'required|date',
    ]);

    $project->update($request->all());

    return redirect()->route('projects.show', $project)->with('success', 'Project bijgewerkt!');
}
public function destroy(Project $project)
{
    $project->delete();
    return redirect()->route('projects.index')->with('success', 'Project verwijderd!');
}
}
