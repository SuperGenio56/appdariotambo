<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pagina2Controller;
use App\Http\Controllers\GradeController; // Calificaciones
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;

/* Route::get('/', function () {
    return view('welcome');
});
*/
// Route::get('/pagina2', [Pagina2Controller::class, 'pagina2']);

Route::get('/', function () {
    // Redirigir la raíz directo a nuestro módulo
    return redirect()->route('grades.index'); 
});

// Esto genera automáticamente las 7 rutas del CRUD
Route::resource('grades', GradeController::class); // Calificaciones
Route::resource('students', StudentController::class); // Estudiantes
Route::resource('subjects', SubjectController::class); // Materias