<h1>Editar Oferta: {{ $oferta->titulo }}</h1>

<form action="{{ route('ofertas.update', $oferta->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Título:</label>
    <input type="text" name="titulo" value="{{ $oferta->titulo }}" required>
    <br>

    <label>Vigencia:</label>
    <input type="date" name="vigencia" value="{{ $oferta->vigencia }}" required>
    <br>

    <label>Tienda:</label>
    <input type="text" name="tienda" value="{{ $oferta->tienda }}" required>
    <br>

    <label>Precio Original:</label>
    <input type="number" name="precio_original" step="0.01" value="{{ $oferta->precio_original }}" required>
    <br>

    <label>Precio Descuento:</label>
    <input type="number" name="precio_descuento" step="0.01" value="{{ $oferta->precio_descuento }}" required>
    <br>

    <button type="submit">Actualizar Oferta</button>
</form>

<a href="{{ route('ofertas.index') }}">Cancelar y volver</a>