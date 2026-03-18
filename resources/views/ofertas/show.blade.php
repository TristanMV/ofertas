<h1>Detalles de la Oferta</h1>

<ul>
    <li><strong>ID:</strong> {{ $oferta->id }}</li>
    <li><strong>Título:</strong> {{ $oferta->titulo }}</li>
    <li><strong>Vigencia:</strong> {{ $oferta->vigencia }}</li>
    <li><strong>Tienda:</strong> {{ $oferta->tienda }}</li>
    <li><strong>Precio Original:</strong> ${{ number_format($oferta->precio_original, 2) }}</li>
    <li><strong>Precio Descuento:</strong> ${{ number_format($oferta->precio_descuento, 2) }}</li>
    <li><strong>Creada el:</strong> {{ $oferta->created_at->format('d/m/Y H:i') }}</li>
</ul>

<hr>
<a href="{{ route('ofertas.index') }}">Volver al listado</a> | 
<a href="{{ route('ofertas.edit', $oferta->id) }}">Editar esta oferta</a>

<form action="{{ route('ofertas.destroy', $oferta->id) }}" method="POST" style="display:inline; margin-left: 10px;">
    @csrf
    @method('DELETE')
    <button type="submit" onclick="return confirm('¿Seguro que quieres borrarla?')">Eliminar Oferta</button>
</form>