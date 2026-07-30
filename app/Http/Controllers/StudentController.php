<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('student.index', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
           'nim' => 'required|max:20',
           'nama' => 'required|min:3|max:100',
           'email' => 'required|email|max:100',
           'jurusan' => 'required|min:3|max:100',
        ]);
        Student::create($validated);
        return redirect()->route('student.index')->with('success', 'Data berhasil disimpan');
    }

    public function load_by_id(string $id)
    {
        $students = Student::all();
        $studentDetail = Student::findOrFail($id);
        return view('student.index', compact('students', 'studentDetail'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
           'nim' => 'required|max:20',
           'nama' => 'required|min:3|max:100',
           'email' => 'required|email|max:100',
           'jurusan' => 'required|min:3|max:100',
        ]);
        Student::where('id', $id)->update($validated);
        return redirect()->route('student.index')->with('success', 'Data berhasil diubah');
    }

    public function delete(string $id)
    {
        $studentDetail = Student::findOrFail($id);
        $studentDetail->delete();
        return redirect()->route('student.index')->with('success', 'Data berhasil dihapus');
    }
}
