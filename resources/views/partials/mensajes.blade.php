{{-- Mensajes de la sesión: 'aviso' (todo bien) y 'problema' (error). Se incluye en el layout. --}}
@if (session('aviso'))
    <div class="mensaje mensaje-ok">{{ session('aviso') }}</div>
@endif
@if (session('problema'))
    <div class="mensaje mensaje-error">{{ session('problema') }}</div>
@endif
