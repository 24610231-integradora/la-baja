<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class studentController extends Controller
{
    public function index()
    {
        $students = Student::all();

    
        $data = [
            'students' => $students,
            'status' => 200
        ];

        return response()->json($data, 200);
    }

    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'Nombre' => 'required|max:255',
             'Ap_paterno' => 'required|max:255',
              'Ap_materno' => 'required|max:255',
              'Sexo'=>'required|max:255',
            'email' => 'required|email|unique:student,email',
            'Carrera' => 'required|max:255'
        ]);

        if ($validator->fails()) {
            $data = [
                'message' => 'Error en la validación de los datos',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            return response()->json($data, 400);
        }

        $student = Student::create([
            'Nombre' => $request->Nombre,
            'Ap_paterno' => $request->Ap_paterno,
             'Ap_materno' => $request->Ap_materno,
             'Sexo' => $request->Sexo,
            'email' => $request->email,
            'Carrera' => $request->Carrera
        ]);

        if (!$student) {
            $data = [
                'message' => 'Error al crear el estudiante',
                'status' => 500
            ];
            return response()->json($data, 500);
        }

        $data = [
            'student' => $student,
            'status' => 201
        ];

        return response()->json($data, 201);

    }

    public function show($id)
    {
        $student = Student::find($id);

        if (!$student) {
            $data = [
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $data = [
            'student' => $student,
            'status' => 200
        ];

        return response()->json($data, 200);
    }

    public function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            $data = [
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }
        
        $student->delete();

        $data = [
            'message' => 'Estudiante eliminado',
            'status' => 200
        ];

        return response()->json($data, 200);
    }

    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            $data = [
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validator = Validator::make($request->all(), [
             'Nombre' => 'required|max:255',
             'Ap_paterno' => 'required|max:255',
              'Ap_materno' => 'required|max:255',
              'Sexo'=>'required|max:255',
            'email' => 'required|email|unique:student,email,' . $id,
            'Carrera' => 'required|max:255'
        ]);

        if ($validator->fails()) {
            $data = [
                'message' => 'Error en la validación de los datos',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            return response()->json($data, 400);
        }

        
            $student->Nombre = $request->Nombre;
            $student->Ap_paterno = $request->Ap_paterno;
            $student->Ap_materno = $request->Ap_materno;
            $student->Sexo = $request->Sexo;
            $student->email = $request->email;
            $student->Carrera = $request->Carrera;


        $student->save();

        $data = [
            'message' => 'Estudiante actualizado',
            'student' => $student,
            'status' => 200
        ];

        return response()->json($data, 200);

    }

    public function updatePartial(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            $data = [
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $validator = Validator::make($request->all(), [
             'Nombre' => 'required|max:255',
             'Ap_paterno' => 'required|max:255',
              'Ap_materno' => 'required|max:255',
              'Sexo'=>'required|max:255',
            'email' => 'required|email|unique:student',
            'Carrera' => 'required|max:255'
        ]);

        if ($validator->fails()) {
            $data = [
                'message' => 'Error en la validación de los datos',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            return response()->json($data, 400);
        }        
           if ($request->has('Nombre')) {
            $student->Nombre = $request->Nombre;
         }
 
          if ($request->has('Ap_paterno')) {
          $student->Ap_paterno = $request->Ap_paterno;
         }
 
          if ($request->has('Ap_materno')) {
          $student->Ap_materno = $request->Ap_materno;
         }
 
     if ($request->has('Sexo')) {
        $student->Sexo = $request->Sexo;
        }
 
         if ($request->has('email')) {
             $student->email = $request->email;
         }
 
         if ($request->has('Carrera')) {
             $student->Carrera = $request->Carrera;
         }

        $student->save();

        $data = [
            'message' => 'Estudiante actualizado',
            'student' => $student,
            'status' => 200
        ];

        return response()->json($data, 200);
    }

}