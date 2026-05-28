<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Académico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    
    <header class="bg-dark text-white p-3 shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <h3 class="m-0">🎓 Módulo Académico</h3>
            <nav>
                <a href="{{ route('students.index') }}" class="text-white text-decoration-none me-4 ">Gestionar Alumnos</a>
                <a href="{{ route('subjects.index') }}" class="text-white text-decoration-none me-4 ">Gestionar Materias</a>
                <a href="{{ route('grades.index') }}" class="text-white text-decoration-none me-4">Listado de Notas</a>
                <a href="{{ route('grades.create') }}" class="btn btn-primary btn-sm">Nueva Calificación</a>
            </nav>
        </div>
    </header>

    <div class="bg-warning text-dark py-1 fw-bold">
        <marquee behavior="scroll" direction="left" scrollamount="6">
            ¡Aviso importante! El registro de notas de la Unidad IV estará habilitado hasta este viernes. Por favor, revise cuidadosamente los promedios antes de guardar.
        </marquee>
    </div>

    <main class="container my-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-dark text-white text-center p-3 mt-auto">
        <p class="m-0">&copy; 2026 - Desarrollo Backend con Laravel | Dario Haziel Tambo Parra</p>
    </footer>

</body>
</html>