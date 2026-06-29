HTML
@extends('layouts.app')

@section('title', 'Listado de Mascotas')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 m-0 text-dark">Listado del Sistema</h2>
        <a href="/pets/create" class="btn btn-success fw-bold">
            <i class="fa-solid fa-plus"></i> Registrar Nueva
        </a>
    </div>

    <div class="card shadow border-0 rounded-4 p-3 mb-4 bg-white">
        <form action="/pets" method="GET" class="row g-2 align-items-center">
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" name="buscar" class="form-control border-start-0 ps-0" placeholder="Buscar por nombre de producto..." value="{{ request('buscar') }}">
                </div>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="fa-solid fa-filter"></i> Filtrar</button>
                <a href="/pets" class="btn btn-outline-secondary w-100 fw-bold"><i class="fa-solid fa-rotate"></i> Limpiar</a>
            </div>
        </form>
    </div>

    @if(session('success'))
        <div class="alert-success shadow-sm">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card shadow border-0 rounded-4 overflow-hidden mb-4">
        <div class="table-responsive">
            <table class="table table-striped table-hover m-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3">Nombre</th>
                        <th class="py-3">Descripción</th>
                        <th class="py-3 text-center">Precio</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mascotas as $mascota)
                        <tr>
                            <td class="py-3 px-4 fw-bold text-secondary">{{ $mascota->id }}</td>
                            <td class="fw-bold text-dark">{{ $mascota->nombre }}</td>
                            <td><small class="text-muted">{{ \Illuminate\Support\Str::limit($mascota->descripcion, 60) }}</small></td>
                            <td class="text-center fw-bold text-success">${{ number_format($mascota->precio, 2, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                <i class="fa-solid fa-folder-open mb-2 d-block fs-3"></i>
                                No se encontraron resultados para tu búsqueda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $mascotas->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection