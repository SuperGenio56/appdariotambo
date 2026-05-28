@extends('layouts.app')

@section('content')
<section class="mb-4 d-flex justify-content-between align-items-center">
    <h2>Administración de Estudiantes</h2>
    
    <div class="d-flex align-items-center gap-3">
        <!-- Botón create -->
        <a href="{{ route('students.create') }}" class="btn btn-success fw-bold text-nowrap">➕ Nuevo Estudiante</a>
        
        <form action="{{ route('students.index') }}" method="GET" class="d-flex m-0">
            <input type="text" name="search" class="form-control me-2" placeholder="Buscar por C.I...." value="{{ request('search') }}">
            <button type="submit" class="btn btn-secondary">Buscar</button>
        </form>
    </div>
</section>

<section class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover table-striped align-middle text-center m-0">
            <thead class="table-dark">
                <tr>
                    <th>Foto</th>
                    <th>Carnet de Identidad (C.I.)</th>
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>Fecha Registro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                <tr>
                    <td>
                        <img src="{{ $student->foto_perfil }}" alt="Avatar" width="45" class="rounded-circle shadow-sm">
                    </td>
                    <td class="fw-bold">{{ $student->ci }}</td>
                    <td>{{ $student->nombres }}</td>
                    <td>{{ $student->apellidos }}</td>
                    <td>{{ $student->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('students.edit', $student) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar este estudiante? Se borrarán todas sus calificaciones registradas.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No hay estudiantes registrados con esos criterios.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer d-flex justify-content-center pt-3">
        {{ $students->links('pagination::bootstrap-4') }}
    </div>
</section>
@endsection