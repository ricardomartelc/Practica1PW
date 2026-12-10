{{-- Formulario "añadir al carrito". Necesita: $vendedor y $producto --}}
<form action="{{ route('carrito.anadir') }}" method="POST" class="form-anadir">
    @csrf
    <input type="hidden" name="vendedor_id" value="{{ $vendedor->id }}">
    <input type="hidden" name="producto_id" value="{{ $producto->id }}">
    <input type="number" name="cantidad" value="1" min="1" class="qty">
    <button type="submit" class="btn-small">Añadir</button>
</form>
