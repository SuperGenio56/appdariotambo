@extends('layouts.app')

@section('content')
<section class="mb-4 d-flex justify-content-between align-items-center">
    <h2>Administración de Materias</h2>
    
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('subjects.create') }}" class="btn btn-success fw-bold text-nowrap">➕ Nueva Materia</a>
        <form action="{{ route('subjects.index') }}" method="GET" class="d-flex m-0">
            <input type="text" name="search" class="form-control me-2" placeholder="Buscar materia..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-secondary">Buscar</button>
        </form>
    </div>
</section>

<section class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover table-striped align-middle text-center m-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Sigla</th>
                    <th>Nombre de la Materia</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subjects as $subject)
                <tr>
                    <td class="fw-bold">{{ $subject->id }}</td>
                    <td><span class="badge bg-secondary fs-6">{{ $subject->sigla }}</span></td>
                    <td class="text-start">{{ $subject->nombre }}</td>
                    <td>
                        <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('subjects.destroy', $subject) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro? Si borras esta materia se eliminarán TODAS las calificaciones asociadas a ella.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">No hay materias registradas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer d-flex justify-content-center pt-3">
        {{ $subjects->links('pagination::bootstrap-4') }}
    </div>
</section>
@endsection