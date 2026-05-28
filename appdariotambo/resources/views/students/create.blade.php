@extends('layouts.app')

@section('content')
<section class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white">
                <h4 class="m-0">➕ Registrar Nuevo Estudiante</h4>
            </div>
            <div class="card-body">
                
                <form action="{{ route('students.store') }}" method="POST">
                    @csrf 
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Carnet de Identidad (C.I.)</label>
                        <input type="text" name="ci" class="form-control @error('ci') is-invalid @enderror" value="{{ old('ci') }}" placeholder="Ej: 8765432">
                        @error('ci') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombres</label>
                        <input type="text" name="nombres" class="form-control @error('nombres') is-invalid @enderror" value="{{ old('nombres') }}">
                        @error('nombres') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Apellidos</label>
                        <input type="text" name="apellidos" class="form-control @error('apellidos') is-invalid @enderror" value="{{ old('apellidos') }}">
                        @error('apellidos') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">URL Foto de Perfil (Opcional)</label>
                        <input type="url" name="foto_perfil" class="form-control" placeholder="Dejar en blanco para asignar avatar automático" value="{{ old('foto_perfil') }}">
                    </div>

                    <div class="text-end mt-4">
                        <a href="{{ route('students.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary px-4">Registrar Alumno</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</section>
@endsection