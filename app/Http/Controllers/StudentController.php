<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use \App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view("students.index", compact('students'));
    }
    public function create()
    {
        return view("students.create");
    }
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'date_of_birth' => 'required|date',
        ]);

        // Create a new student record

        Student::create($validatedData);

        // Redirect to the students list with a success message
        return redirect('/students')->with('success', 'Student created successfully!');
    }
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view("students.edit", compact('student'));
    }
    public function update(Request $request, $id)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $id,
            'date_of_birth' => 'required|date',
        ]);

        // Find the student record and update it
        $student = Student::findOrFail($id);
        $student->update($validatedData);

        // Redirect to the student's detail page with a success message
        return redirect("/students")->with('success', 'Student updated successfully!');
    }
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect('/students')->with('success', 'Student deleted successfully!');
    }
}
