<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::all();
        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $dept = new Department();
        $dept->name = $request->name;
        $dept->head = $request->head;
        $dept->staff = $request->staff;
        $dept->save();

        return redirect()->route('departments.index')
                         ->with('success', 'Département créé avec succès');
    }


    public function edit($id)
    {
        $dept = Department::find($id);
        return view('departments.edit', compact('dept'));
    }

    public function update(Request $request, $id)
    {
        
        $dept = Department::find($id);
        $dept->name = $request->name;
        $dept->head = $request->head;
        $dept->staff = $request->staff;
        $dept->save();
        return redirect()->route('departments.index')
                         ->with('success', 'Département mis à jour avec succès');
    }

    public function destroy($id)
    {
        $dept = Department::find($id);
        $dept->delete();

        return redirect()->route('departments.index')
                         ->with('success', 'Département supprimé avec succès');
    }
}