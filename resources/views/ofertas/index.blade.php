<h1>Listado de Ofertas</h1>
<a href="{{ route('ofertas.create') }}">Crear Nueva Oferta</a>

<table border="1">
    <thead>
        <tr>
            <th>Título</th>
            <th>Tienda</th>
            <th>Vigencia</th>
            <th>Precio Original</th>
            <th>Precio Descuento</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($ofertas as $oferta)
            <tr>
                <td>{{ $oferta->titulo }}</td>
                <td>{{ $oferta->tienda }}</td>
                <td>{{ $oferta->vigencia }}</td>
                <td>${{ $oferta->precio_original }}</td>
                <td>${{ $oferta->precio_descuento }}</td>
                <td>
                    <a href="{{ route('ofertas.show', $oferta->id) }}">Ver</a>
                    <a href="{{ route('ofertas.edit', $oferta->id) }}">Editar</a>
                    
                    <form action="{{ route('ofertas.destroy', $oferta->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>