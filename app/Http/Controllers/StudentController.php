<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();
        return response()->json($students);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $lastStudent = Student::latest()->first();
        if ($lastStudent) {
            $lastIdNumber = intval(substr($lastStudent->student_id, 3));
            $newIDNumber='ST'. str_pad($lastIdNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newIDNumber = 'ST0001';
        }
        $request->merge(['adNo' => $newIDNumber]);
        $validation = $request->validate([
            'adNo' => 'required|unique:students,adNo',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'age' => 'required|integer|min:1',
            'grade' => 'required|string|max:255',
        ]);
        $student=Student::create($validation);
        return response()->json(['message'=>'Student created successfully','student'=>$student],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $id)
    {
        $student= Student::where('adNo',$id)->get();
        return response()->json($student);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, String $id)
    {
        $student= Student::where('student_id',$id)->first();
        if(!$student){
            return response()->json(['message'=>'Student not found'],404);
        }       
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,'.$student->id,
            'age' => 'required|integer|min:1',
            'grade' => 'required|string|max:255',
        ]);
        $student->update($validate);
        return response()->json(['message'=>'Student updated successfully','student'=>$student],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(String $id)
    {
        $student= Student::where('student_id',$id)->first();
        if(!$student){
            return response()->json(['message'=>'Student not found'],404);
        }
        $student->delete();
        return response()->json(['message'=>'Student deleted successfully'],200);
    
    }
}
