<?php

namespace App\Http\Controllers;
use App\Models\Student;
use Inertia\Inertia;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(){

    $students = Student::latest()->get();

    return Inertia::render('Index', [
        'students' => $students
    ]);
        
    }
    public function create(){
        return Inertia::render('Create');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'student_number' => ['required', 'string', 'max:255'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'max:255'],
            'birthdate' => ['nullable', 'date'],
            
        ]);

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Student created successfully.');
    }
}
