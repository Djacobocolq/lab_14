@extends('layouts.app')

@section('content')
<style>
    .card {
        border-radius: 15px !important;
    }
    .card-header {
        border-radius: 15px 15px 0 0 !important;
    }
    .nota-item {
        transition: 0.2s ease-in-out;
        border-left: 5px solid #0d6efd;
    }
    .nota-item:hover {
        transform: scale(1.01);
        background: #f8f9fa;
    }
    .titulo-nota {
        color: #0d6efd;
        font-weight: 700;
    }
    .badge-notas {
        font-size: 0.9rem;
        background: linear-gradient(90deg, #0d6efd, #0aa2ff);
        color: white !important;
    }
    .form-section {
        background: linear-gradient(135deg, #eef2ff, #dbe4ff);
    }
</style>

<div class="container mt-4">
    <h1 class="text-center mb-4 fw-bold" style="color:#0d6efd;">Notas y Recordatorios</h1>

    {{-- FORMULARIO PARA CREAR NUEVA NOTA --}}
    <div class="card mb-4 shadow-sm form-section">
        <div class="card-header fw-bold bg-primary text-white">
            Crear Nueva Nota
        </div>
        <div class="card-body">
            <form action="{{ route('notas.store') }}" method="POST">
                @csrf

                <div class="row mb-3">
                    {{-- Usuario --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Seleccionar Usuario</label>
                        <select name="user_id" class="form-select shadow-sm" required>
                            @foreach(\App\Models\User::all() as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Título --}}
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Título</label>
                        <input type="text" name="titulo" class="form-control shadow-sm" placeholder="Escribe el título..." required>
                    </div>
                </div>

                {{-- Contenido --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Contenido</label>
                    <textarea name="contenido" rows="3" class="form-control shadow-sm" placeholder="Contenido..." required></textarea>
                </div>

                {{-- Fecha de vencimiento --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Fecha de Vencimiento</label>
                    <input type="datetime-local" name="fecha_vencimiento" class="form-control shadow-sm" required>
                </div>

                <button type="submit" class="btn btn-primary shadow px-4">
                    Guardar Nota
                </button>
            </form>
        </div>
    </div>

    {{-- MENSAJES --}}
    @if(session('success'))
        <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
    @endif

    {{-- LISTADO DE NOTAS AGRUPADAS POR USUARIO --}}
    @foreach($notas->groupBy('user.name') as $userName => $userNotas)
        <div class="card mb-4 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center bg-light fw-semibold">
                <span><strong>Usuario:</strong> {{ $userName }}</span>
                <span class="badge badge-notas">{{ $userNotas->count() }} Notas</span>
            </div>

            <div class="card-body">
                @foreach($userNotas as $nota)
                    <div class="nota-item border rounded p-3 mb-3 shadow-sm">

                        {{-- Información Nota --}}
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="titulo-nota">{{ $nota->titulo }}</h5>
                                <p>{{ $nota->contenido }}</p>
                            </div>

                            <div class="text-end">
                                @if($nota->recordatorio)
                                    <small class="text-muted d-block">
                                        <strong>Vence:</strong> {{ $nota->recordatorio->fecha_vencimiento }}
                                    </small>
                                @endif
                            </div>
                        </div>

                        {{-- BOTÓN ACTIVIDADES --}}
                        @if($nota->recordatorio)
                            <a href="{{ route('actividades.index', ['recordatorio_id' => $nota->recordatorio->id]) }}"
                            class="btn btn-outline-primary btn-sm mt-2 shadow-sm">
                                Actividades ({{ $nota->recordatorio->actividades()->count() }})
                            </a>
                        @endif

                        {{-- BOTÓN ELIMINAR --}}
                        <form action="{{ route('notas.destroy', $nota->id) }}" method="POST" class="mt-2">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm shadow-sm">
                                🗑 Eliminar Nota
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

</div>
@endsection
