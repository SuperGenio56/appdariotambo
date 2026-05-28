@extends('layouts.app')

@section('content')
<section class="mb-4 d-flex justify-content-between align-items-center">
    <h2>Registro de Calificaciones</h2>
    
    <form action="{{ route('grades.index') }}" method="GET" class="d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Buscar alumno..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-secondary">Filtrar</button>
    </form>
</section>

<section class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover table-striped align-middle text-center m-0">
            <thead class="table-primary">
                <tr>
                    <th>Foto</th>
                    <th>Estudiante (CI)</th>
                    <th>Materia</th>
                    <th>Nota 1</th>
                    <th>Nota 2</th>
                    <th>Promedio Final</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($grades as $grade)
                <tr>
                    <td>
                        <img src="{{ $grade->student->foto_perfil }}" alt="Avatar" width="45" class="rounded-circle shadow-sm">
                    </td>
                    <td class="text-start">{{ $grade->student->nombres }} {{ $grade->student->apellidos }} <br><small class="text-muted">{{ $grade->student->ci }}</small></td>
                    <td>{{ $grade->subject->nombre }}</td>
                    <td>{{ $grade->nota_1 }}</td>
                    <td>{{ $grade->nota_2 }}</td>
                    
                    <td class="fw-bold fs-5 @if($grade->nota_final >= 51) text-success @else text-danger @endif">
                        {{ $grade->nota_final }}
                    </td>
                    <td>
                        @if($grade->nota_final >= 51)
                            <span class="badge bg-success">Aprobado</span>
                        @else
                            <span class="badge bg-danger">Reprobado</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('grades.edit', $grade) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('grades.destroy', $grade) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar este registro?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Borrar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">No hay calificaciones registradas o no coincide con la búsqueda.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer d-flex justify-content-center pt-3">
        {{ $grades->links('pagination::bootstrap-4') }}
    </div>
</section>
@endsection