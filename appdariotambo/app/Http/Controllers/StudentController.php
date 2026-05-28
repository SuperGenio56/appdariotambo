<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Http\Requests\StudentRequest;

class StudentController extends Controller
{
    // 1. LISTAR ESTUDIANTES
    public function index(Request $request)
    {
        $query = Student::query();

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('nombres', 'like', "%{$search}%")
                  ->orWhere('apellidos', 'like', "%{$search}%")
                  ->orWhere('ci', 'like', "%{$search}%");
        }

        $students = $query->paginate(10);
        return view('students.index', compact('students'));
    }

    // 2. VISTA FORMULARIO CREAR
    public function create()
    {
        return view('students.create');
    }

    // 3. GUARDAR ESTUDIANTE
    public function store(StudentRequest $request)
    {
        $data = $request->validated();

        // Si no subió foto, generamos el avatar automático con sus iniciales
        if (empty($data['foto_perfil'])) {
            $data['foto_perfil'] = 'https://ui-avatars.com/api/?name=' . urlencode($data['nombres'] . ' ' . $data['apellidos']) . '&background=random&color=fff';
        }

        Student::create($data);

        return redirect()->route('students.index')->with('success', 'Estudiante registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    // 4. VISTA FORMULARIO EDITAR
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // 5. ACTUALIZAR ESTUDIANTE
    public function update(StudentRequest $request, Student $student)
    {
        $data = $request->validated();

        // Regeneramos el avatar por si cambió de nombre o apellido
        if (empty($data['foto_perfil'])) {
            $data['foto_perfil'] = 'https://ui-avatars.com/api/?name=' . urlencode($data['nombres'] . ' ' . $data['apellidos']) . '&background=random&color=fff';
        }

        $student->update($data);

        return redirect()->route('students.index')->with('success', 'Datos del estudiante actualizados.');
    }

    // 6. ELIMINAR ESTUDIANTE
    public function destroy(Student $student)
    {
        // Gracias al onDelete('cascade') en la BD, al borrar el alumno se borrarán sus notas automáticamente
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Estudiante y sus calificaciones asociadas eliminados.');
    }
}