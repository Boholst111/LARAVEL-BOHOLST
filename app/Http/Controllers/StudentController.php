<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:150',
            'gender' => 'required|in:Male,Female',
        ]);

        DB::table('students')->insert([
            'name' => $request->name,
            'age' => $request->age,
            'gender' => $request->gender,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('students.index')->with('success', 'Student added successfully!');
    }

    public function index()
    {
        $students = DB::table('students')->get();
        return response()->json($students);
    }
}
