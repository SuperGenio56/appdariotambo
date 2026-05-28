<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Http\Requests\GradeRequest;

class GradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // 1. LISTAR (Leer)
    public function index(Request $request)
    {
        // Traemos las notas con las relaciones. Filtro por nombre
        $query = Grade::with(['student', 'subject']);
        
        // Filtro básico de búsqueda
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->whereHas('student', function($q) use ($search) {
                $q->where('nombres', 'like', "%{$search}%")
                  ->orWhere('apellidos', 'like', "%{$search}%");
            });
        }

        $grades = $query->paginate(10);
        return view('grades.index', compact('grades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    // 2. FORMULARIO DE CREACIÓN
    public function create()
    {
        // Mandamos los estudiantes y materias a la vista para llenar los "select"
        $students = Student::all();
        $subjects = Subject::all();
        return view('grades.create', compact('students', 'subjects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    // 3. GUARDAR EN BASE DE DATOS
    // En vez de Request, usamos nuestro GradeRequest para validar primero
    public function store(GradeRequest $request) 
    {
        $data = $request->validated();

        // Cálculo automático del promedio
        $data['nota_final'] = ($data['nota_1'] + $data['nota_2']) / 2;

        Grade::create($data);

        return redirect()->route('grades.index')->with('success', 'Calificación registrada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    // 4. VER DETALLE
    public function show(Grade $grade)
    {
        return view('grades.show', compact('grade'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    // 5. FORMULARIO DE EDICIÓN
    public function edit(Grade $grade)
    {
        $students = Student::all();
        $subjects = Subject::all();
        return view('grades.edit', compact('grade', 'students', 'subjects'));
    }

    /**
     * Update the specified resource in storage.
     */
    // 6. ACTUALIZAR EN BASE DE DATOS
    public function update(GradeRequest $request, Grade $grade)
    {
        $data = $request->validated();

        // Recalculamos el promedio por si modificó alguna nota
        $data['nota_final'] = ($data['nota_1'] + $data['nota_2']) / 2;

        $grade->update($data);

        return redirect()->route('grades.index')->with('success', 'Calificación actualizada.');
    }

    /**
     * Remove the specified resource from storage.
     */
    // 7. ELIMINAR
    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('grades.index')->with('success', 'Registro eliminado.');
    }
}
