@extends('layouts.app')

@section('page-title', 'Productos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Lista de Productos</h3>
    <a href="{{ route('productos.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nuevo Producto
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>SKU</th>
                        <th>Nombre</th>
                        <th>Precio Neto</th>
                        <th>Precio Venta</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $producto)
                        <tr>
                            <td>{{ $producto->id }}</td>
                            <td>{{ $producto->sku }}</td>
                            <td>{{ $producto->nombre }}</td>
                            <td>${{ number_format($producto->precio_neto, 0, ',', '.') }}</td>
                            <td>${{ number_format($producto->precio_venta, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-{{ $producto->stock_actual <= $producto->stock_bajo ? 'danger' : 'success' }}">
                                    {{ $producto->stock_actual }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('productos.show', $producto) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('productos.edit', $producto) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('productos.destroy', $producto) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar este producto?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No hay productos registrados</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
