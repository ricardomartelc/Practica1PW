<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Equipo - Grupo ODS 12</title>
    <link rel="stylesheet" href="{{ asset('css/grupo4.css') }}">
</head>
<body>

    <!-- Menú de navegación superior -->
    @include('partials.header')

    <section class="team">
        <span class="chapter-number">El equipo</span>
        <h2>Quiénes hacemos el proyecto</h2>

        <div class="team-grid">
            
            <!-- Miembro 1 -->
            <div class="team-member">
                <p class="role">Miembro 01</p>
                <a href="/paginaPersonal/Ricardo">Ricardo Martel</a>
            </div>

            <!-- Miembro 2 -->
            <div class="team-member">
                <p class="role">Miembro 02</p>
                <a href="/paginaPersonal/Rosalinda">Rosalinda</a>
            </div>

            <!-- Miembro 3 -->
            <div class="team-member">
                <p class="role">Miembro 03</p>
                <a href="/paginaPersonal/Adrian">Adrián</a>
            </div>

        </div>
    </section>

    @include('partials.footer')

</body>
</html>