HTML
@extends('layouts.app')

@section('title', 'Nueva Mascota')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-success text-white text-center py-3 rounded-top-4">
                <h3 class="m-0 h5">Registrar Mascota</h3>
            </div>
            <div class="card-body p-4">
                <form>
                    <div class="mb-3">
                        <label for="nombre" class="form-label fw-bold">Nombre</label>
                        <input type="text" class="form-control rounded-3" id="nombre" placeholder="Ej. Firulais">
                    </div>

                    <div class="mb-3">
                        <label for="especie" class="form-label fw-bold">Especie</label>
                        <input type="text" class="form-control rounded-3" id="especie" placeholder="Ej. Perro, Gato">
                    </div>

                    <div class="mb-3">
                        <label for="edad" class="form-label fw-bold">Edad (años)</label>
                        <input type="number" class="form-control rounded-3" id="edad" placeholder="Ej. 3">
                    </div>

                    <div class="d-grid mt-4">
                        <button type="button" class="btn btn-success btn-lg rounded-3 shadow-sm fw-bold">
                            <i class="fa-solid fa-floppy-disk"></i> Guardar Mascota
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection