@extends('layouts.app')

@section('page-title', 'Detalle Usuario')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Información del Usuario</h5>
                <div>
                    <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    <a href="{{ route('usuarios.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th width="200">ID:</th>
                        <td>{{ $usuario->id }}</td>
                    </tr>
                    <tr>
                        <th>RUT:</th>
                        <td>{{ $usuario->rut }}</td>
                    </tr>
                    <tr>
                        <th>Nombre:</th>
                        <td>{{ $usuario->nombre }}</td>
                    </tr>
                    <tr>
                        <th>Apellido:</th>
                        <td>{{ $usuario->apellido }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $usuario->email }}</td>
                    </tr>
                    <tr>
                        <th>Fecha de creación:</th>
                        <td>{{ $usuario->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Última actualización:</th>
                        <td>{{ $usuario->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
