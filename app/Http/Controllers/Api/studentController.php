<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Validator;

class studentController extends Controller
{
    public function index()
    {
        $students = Student::all();

        if ($students->isEmpty()) {
            $data = [
                'message' => 'No students found',
                'status' => '404',
            ];
            return response()->json($data, 404);
        }
        $data = [
            'students' => $students,
            'message' => 'Students found',
            'status' => '200',
        ];

        return response()->json($data, 200);
    }

    public function store (Request $request)
    {
        $lastName = $request->input('last_name', $request->input('last name'));

        $Validator = Validator::make($request->all(),[
            'name' => 'required|string|max:255',
            'last_name' => 'required_without:last name|string|max:255',
            'last name' => 'required_without:last_name|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required|string|max:20',
        ]);
    
        if ($Validator->fails()) {
            $data = [
                'message' => 'Validation errors',
                'errors' => $Validator->errors(),
                'status' => '422',
            ];
            return response()->json($data, 422);
        }

        $student = Student::create([
            'name' => $request->input('name'),
            'last_name' => $lastName,
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
        ]);

        if (!$student) {
            $data = [
                'message' => 'Student not created',
                'status' => '500',
            ];
            return response()->json($data, 500);
        }

        $data = [
            'student' => $student,
            'message' => 'Student created',
            'status' => '201',
        ];

        return response()->json($data, 201);
    }

    public function show($id)
    {

        $student = Student::find($id, ['*']);

        if (!$student) {
            $data = [
                'message' => 'Student not found',
                'status' => '404',
            ];
            return response()->json($data, 404);
        }
        $data = [
            'student' => $student,
            'message' => 'Student found',
            'status' => '200',
        ];
        return response()->json($data, 200);

    }
    
    public function destroy($id)
    {
        $student = Student::find($id, ['*']);

        if (!$student) {
            $data = [
                'message' => 'Student not found',
                'status' => '404',
            ];
            return response()->json($data, 404);
        }

        $student->delete();

        $data = [
            'message' => 'Student deleted',
            'status' => '200',
        ];
        return response()->json($data, 200);
    }


    public function update($id, Request $request)
    {
        $student = Student::find($id, ['*']);
        if (!$student) {
            $data = [
                'message' => 'Student not found',
                'status' => '404',
            ];
            return response()->json($data, 404);
        }
        $student->update($request->all());
        $data = [
            'message' => 'Student updated',
            'status' => '200',
        ];
        return response()->json($data, 200);
    }

    public function updatePartial($id, Request $request)
    {
        $student = Student::find($id, ['*']);
        if (!$student) {
            $data = [
                'message' => 'Student not found',
                'status' => '404',
            ];
        }
    }
}
