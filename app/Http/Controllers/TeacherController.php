<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::all();
        return view('teachers.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('teachers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email',
            'phone' => 'nullable|string|max:20',
            'department' => 'required|string|max:255',
        ]);

        Teacher::create($validatedData);

        return redirect()->route('teachers.index')->with('success', 'Teacher added successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     * HTTP Method: GET
     * URL: /teachers/{teacher}
     */
    public function edit(Teacher $teacher)
    {
        // Pass the specific teacher record to the edit view
        return view('teachers.edit', compact('teacher'));
    }

    /**
     * Update the specified resource in storage.
     * HTTP Method: PUT/PATCH
     * URL: /teachers/{teacher}
     */
    public function update(Request $request, Teacher $teacher)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'phone' => 'nullable|string|max:20',
            'department' => 'required|string|max:255',
        ]);

        $teacher->update($validatedData);

        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     * HTTP Method: DELETE
     * URL: /teachers/{teacher}
     */
    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully!');
    }
}
