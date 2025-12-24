@extends('layouts.app')

@section('page-title', 'Detalle Producto')

@section('content')
<div class="row">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Información del Producto</h5>
                <div>
                    <a href="{{ route('productos.edit', $producto) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    <a href="{{ route('productos.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        @if($producto->imagen)
                            <img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" class="img-fluid rounded">
                        @else
                            <div class="bg-light p-5 text-center rounded">
                                <i class="fas fa-image fa-5x text-muted"></i>
                                <p class="mt-2 text-muted">Sin imagen</p>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <table class="table">
                            <tr>
                                <th width="200">ID:</th>
                                <td>{{ $producto->id }}</td>
                            </tr>
                            <tr>
                                <th>SKU:</th>
                                <td>{{ $producto->sku }}</td>
                            </tr>
                            <tr>
                                <th>Nombre:</th>
                                <td>{{ $producto->nombre }}</td>
                            </tr>
                            <tr>
                                <th>Descripción Corta:</th>
                                <td>{{ $producto->descripcion_corta }}</td>
                            </tr>
                            <tr>
                                <th>Descripción Larga:</th>
                                <td>{{ $producto->descripcion_larga }}</td>
                            </tr>
                            <tr>
                                <th>Precio Neto:</th>
                                <td>${{ number_format($producto->precio_neto, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Precio Venta:</th>
                                <td>${{ number_format($producto->precio_venta, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Stock Actual:</th>
                                <td>
                                    <span class="badge bg-{{ $producto->stock_actual <= $producto->stock_bajo ? 'danger' : 'success' }}">
                                        {{ $producto->stock_actual }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Stock Mínimo:</th>
                                <td>{{ $producto->stock_minimo }}</td>
                            </tr>
                            <tr>
                                <th>Stock Bajo:</th>
                                <td>{{ $producto->stock_bajo }}</td>
                            </tr>
                            <tr>
                                <th>Stock Alto:</th>
                                <td>{{ $producto->stock_alto }}</td>
                            </tr>
                            <tr>
                                <th>Fecha de creación:</th>
                                <td>{{ $producto->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Última actualización:</th>
                                <td>{{ $producto->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
