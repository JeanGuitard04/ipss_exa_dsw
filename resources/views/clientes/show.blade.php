@extends('layouts.app')

@section('page-title', 'Detalle Cliente')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Información del Cliente</h5>
                <div>
                    <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    <a href="{{ route('clientes.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th width="250">ID:</th>
                        <td>{{ $cliente->id }}</td>
                    </tr>
                    <tr>
                        <th>RUT Empresa:</th>
                        <td>{{ $cliente->rut_empresa }}</td>
                    </tr>
                    <tr>
                        <th>Razón Social:</th>
                        <td>{{ $cliente->razon_social }}</td>
                    </tr>
                    <tr>
                        <th>Rubro:</th>
                        <td>{{ $cliente->rubro }}</td>
                    </tr>
                    <tr>
                        <th>Teléfono:</th>
                        <td>{{ $cliente->telefono }}</td>
                    </tr>
                    <tr>
                        <th>Dirección:</th>
                        <td>{{ $cliente->direccion }}</td>
                    </tr>
                    <tr>
                        <th>Nombre Persona de Contacto:</th>
                        <td>{{ $cliente->nombre_contacto }}</td>
                    </tr>
                    <tr>
                        <th>Email Persona de Contacto:</th>
                        <td>{{ $cliente->email_contacto }}</td>
                    </tr>
                    <tr>
                        <th>Fecha de creación:</th>
                        <td>{{ $cliente->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Última actualización:</th>
                        <td>{{ $cliente->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
