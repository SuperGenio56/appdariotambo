@extends('layouts.app')

@section('content')
<section class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-dark">
                <h4 class="m-0">✏️ Editar Materia</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('subjects.update', $subject) }}" method="POST">
                    @csrf 
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-bold">Sigla</label>
                        <input type="text" name="sigla" class="form-control @error('sigla') is-invalid @enderror" value="{{ old('sigla', $subject->sigla) }}">
                        @error('sigla') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre de la Materia</label>
                        <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $subject->nombre) }}">
                        @error('nombre') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>
                    <div class="text-end mt-4">
                        <a href="{{ route('subjects.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                        <button type="submit" class="btn btn-warning px-4 fw-bold">Actualizar Materia</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection