<form action="{{ route('ofertas.store') }}" method="POST">
    @csrf
    <input type="text" name="titulo" placeholder="Título">
    <input type="date" name="vigencia">
    <input type="text" name="tienda" placeholder="Tienda">
    <input type="number" name="precio_original" step="0.01">
    <input type="number" name="precio_descuento" step="0.01">
    <button type="submit">Guardar Oferta</button>
</form>
<a href="{{ route('ofertas.index') }}">Cancelar</a>