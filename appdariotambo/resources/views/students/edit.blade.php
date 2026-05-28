@extends('layouts.app')

@section('content')
<section class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-dark">
                <h4 class="m-0">✏️ Editar Datos del Estudiante</h4>
            </div>
            <div class="card-body">
                
                <form action="{{ route('students.update', $student) }}" method="POST">
                    @csrf 
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Carnet de Identidad (C.I.)</label>
                        <input type="text" name="ci" class="form-control @error('ci') is-invalid @enderror" value="{{ old('ci', $student->ci) }}">
                        @error('ci') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombres</label>
                        <input type="text" name="nombres" class="form-control @error('nombres') is-invalid @enderror" value="{{ old('nombres', $student->nombres) }}">
                        @error('nombres') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Apellidos</label>
                        <input type="text" name="apellidos" class="form-control @error('apellidos') is-invalid @enderror" value="{{ old('apellidos', $student->apellidos) }}">
                        @error('apellidos') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>

                    <div class="text-end mt-4">
                        <a href="{{ route('students.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                        <button type="submit" class="btn btn-warning px-4 fw-bold">Actualizar Datos</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</section>
@endsection