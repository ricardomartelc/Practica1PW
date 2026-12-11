<nav>
    <a href="/paginaPersonal/Ricardo">Ricardo</a>
    <a href="/paginaPersonal/Rosalinda">Rosalinda</a>
    <a href="/paginaPersonal/Adrian">Adrián</a>
    <a href="{{ route('productos.index') }}">Productos</a>
    <a href="{{ route('puestos.index') }}">Puestos</a>
    <a href="{{ route('carrito.index') }}">Carrito ({{ \App\Carrito::unidades() }})</a>

    {{-- Práctica 6: el muro que corresponde al usuario; sin login lleva al login --}}
    <a href="{{ session('vendedor_id') ? route('muro.index', 'vendedores') : (session('cliente_id') ? route('muro.index', 'usuarios') : route('login')) }}">Muro</a>

    {{-- Práctica 4: menú desplegable. Cada miembro añade su <a> dentro del <div class="submenu"> --}}
    <div class="desplegable">
        <span class="desplegable-titulo">Práctica4</span>
        <div class="submenu">
            <a href="{{ route('practica4.basicoRMC') }}">Básico RMC</a>
            <a href="{{ route('practica4.sensoresRMC') }}">Sensores RMC</a>
            <a href="{{ route('practica4.graficosRMC') }}">Gráficos RMC</a>
            <a href="{{ route('practica4.basicoAPM') }}">Básico APM</a>
            <a href="{{ route('practica4.sensoresAPM') }}">Sensores APM</a>
            <a href="{{ route('practica4.graficosAPM') }}">Gráficos APM</a>
            <a href="{{ route('practica4.basicoRCBA') }}">Básico RCBA</a>
            <a href="{{ route('practica4.sensoresRCBA') }}">Sensores RCBA</a>
            <a href="{{ route('practica4.graficosRCBA') }}">Gráficos RCBA</a>
        </div>
    </div>

    {{-- Zona de usuario: quién está conectado, o enlaces para entrar --}}
    @if (session('nombre_usuario'))
        <span class="nav-user">{{ session('vendedor_id') ? 'Vendedor' : 'Cliente' }}: {{ session('nombre_usuario') }}</span>
        <form action="{{ route('logout') }}" method="POST" style="margin: 0">
            @csrf
            <button type="submit" class="btn-ghost" style="padding: 6px 16px; background: none; cursor: pointer">Salir</button>
        </form>
    @else
        <a href="{{ route('login') }}" class="nav-user">Entrar</a>
        <a href="{{ route('registro') }}">Registro</a>
    @endif
</nav>
