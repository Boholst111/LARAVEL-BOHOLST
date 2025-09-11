<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    /**
     * Show the form to create a teacher.
     */
    public function create()
    {
        return view('teachers.create');
    }

    /**
     * Store a new teacher.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:teachers',
            'phone'      => 'nullable|string|max:20',
            'department' => 'required|string|max:100',
        ]);

        Teacher::create($request->all());

        return redirect()->back()->with('success', 'Teacher added successfully!');
    }

    /**
     * List all teachers.
     */
    public function index()
    {
        $teachers = Teacher::all();
        return view('teachers.index', compact('teachers'));
    }
}
