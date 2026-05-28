@extends('layouts.app')

@section('content')
<section class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-dark">
                <h4 class="m-0">✏️ Editar Calificación</h4>
            </div>
            <div class="card-body">
                
                <form action="{{ route('grades.update', $grade) }}" method="POST">
                    @csrf 
                    @method('PUT') <div class="mb-3">
                        <label class="form-label fw-bold">Estudiante</label>
                        <select name="student_id" class="form-select @error('student_id') is-invalid @enderror">
                            <option value="">-- Seleccione un estudiante --</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ (old('student_id', $grade->student_id) == $student->id) ? 'selected' : '' }}>
                                    {{ $student->nombres }} {{ $student->apellidos }} (CI: {{ $student->ci }})
                                </option>
                            @endforeach
                        </select>
                        @error('student_id') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Materia</label>
                        <select name="subject_id" class="form-select @error('subject_id') is-invalid @enderror">
                            <option value="">-- Seleccione una materia --</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ (old('subject_id', $grade->subject_id) == $subject->id) ? 'selected' : '' }}>
                                    {{ $subject->nombre }} ({{ $subject->sigla }})
                                </option>
                            @endforeach
                        </select>
                        @error('subject_id') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nota 1</label>
                            <input type="number" step="0.01" name="nota_1" class="form-control @error('nota_1') is-invalid @enderror" value="{{ old('nota_1', $grade->nota_1) }}">
                            @error('nota_1') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nota 2</label>
                            <input type="number" step="0.01" name="nota_2" class="form-control @error('nota_2') is-invalid @enderror" value="{{ old('nota_2', $grade->nota_2) }}">
                            @error('nota_2') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="alert alert-info border-info">
                        ℹ️ <strong>Atención:</strong> El sistema recalculará el promedio final automáticamente si modificas alguna nota.
                    </div>

                    <div class="text-end mt-4">
                        <a href="{{ route('grades.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                        <button type="submit" class="btn btn-warning px-4 fw-bold">Actualizar Calificación</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</section>
@endsection