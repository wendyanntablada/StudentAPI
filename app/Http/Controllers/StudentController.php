<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // GET all students
    public function index()
    {
        return Student::all();
    }

    // STORE student
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students',
            'course' => 'required',
        ]);

        $student = Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'course' => $request->course,
        ]);

        return response()->json($student, 201);
    }

    // SHOW single student
    public function show(Student $student)
    {
        return response()->json($student);
    }

    // UPDATE student
    public function update(Request $request, Student $student)
    {
        $student->update([
            'name' => $request->name,
            'email' => $request->email,
            'course' => $request->course,
        ]);

        return response()->json($student);
    }

    // DELETE student
    public function destroy(Student $student)
    {
        $student->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}