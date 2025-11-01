@extends('layouts.app')

@section('content')
<div class="container py-5 px-3 px-md-5" id="app-container">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-bold text-light mb-0">📋 Productivity Dashboard</h1>
            <p class="text-light-50">Kelola, pantau, dan selesaikan tugasmu dengan efisien.</p>
        </div>
    </div>

    @php
        $total = count($tasks);
        $done = count($tasks->where('is_done', true));
        $pending = $total - $done;
        $progress = $total > 0 ? round(($done / $total) * 100) : 0;
    @endphp

    <!-- Statistik -->
    <div class="row text-center text-light mb-4">
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="stat-card bg-dark border border-secondary rounded-4 py-3">
                <h2 class="fw-bold text-primary mb-0">{{ $total }}</h2>
                <small class="text-light-50">Total Tugas</small>
            </div>
        </div>
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="stat-card bg-dark border border-secondary rounded-4 py-3">
                <h2 class="fw-bold text-success mb-0">{{ $done }}</h2>
                <small class="text-light-50">Selesai</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card bg-dark border border-secondary rounded-4 py-3">
                <h2 class="fw-bold text-warning mb-0">{{ $pending }}</h2>
                <small class="text-light-50">Belum Selesai</small>
            </div>
        </div>
    </div>

    <!-- Progress -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="text-light small">📈 Progress Penyelesaian</span>
            <span class="text-light small">{{ $progress }}%</span>
        </div>
        <div class="progress" style="height: 10px;">
            <div class="progress-bar bg-primary" style="width: {{ $progress }}%; transition: width 0.6s ease;"></div>
        </div>
    </div>

    <!-- Form Tambah -->
    <div class="card bg-dark border border-secondary shadow-sm mb-4 rounded-4">
        <div class="card-body">
            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="title" class="form-control bg-dark text-light border-secondary"
                               placeholder="Judul tugas..." required>
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="deadline" class="form-control bg-dark text-light border-secondary">
                    </div>
                    <div class="col-md-3">
                        <select name="priority" class="form-select bg-dark text-light border-secondary">
                            <option value="low">Prioritas Rendah</option>
                            <option value="medium" selected>Prioritas Sedang</option>
                            <option value="high">Prioritas Tinggi</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100 rounded-3">+ Tambah</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Filter -->
    <div class="d-flex gap-2 mb-4">
        <a href="{{ route('tasks.index') }}" class="btn {{ request('filter') == null ? 'btn-primary' : 'btn-outline-light' }} btn-sm px-3 rounded-pill">Semua</a>
        <a href="{{ route('tasks.index', ['filter' => 'pending']) }}" class="btn {{ request('filter') == 'pending' ? 'btn-primary' : 'btn-outline-light' }} btn-sm px-3 rounded-pill">Belum Selesai</a>
        <a href="{{ route('tasks.index', ['filter' => 'done']) }}" class="btn {{ request('filter') == 'done' ? 'btn-primary' : 'btn-outline-light' }} btn-sm px-3 rounded-pill">Selesai</a>
    </div>

    <!-- Daftar Tugas -->
    <div class="row g-3">
        @forelse($tasks as $task)
        <div class="col-md-6 col-lg-4 fade-in">
            <div class="card bg-dark border border-secondary shadow-sm hover-glow rounded-4">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div>
                        <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <button class="btn btn-sm {{ $task->is_done ? 'btn-success' : 'btn-outline-success' }}">
                                {{ $task->is_done ? '✔' : '' }}
                            </button>
                        </form>

                        <h5 class="fw-semibold mt-2 mb-1 {{ $task->is_done ? 'text-decoration-line-through text-muted' : 'text-light' }}">
                            {{ $task->title }}
                        </h5>

                        @if($task->deadline)
                            <p class="text-secondary small mb-0">
                                🗓️ {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}
                            </p>
                        @endif

                        <span class="badge priority-badge mt-2 {{ $task->priority }}">
                            {{ ucfirst($task->priority) }}
                        </span>

                    </div>

                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm">🗑</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <p class="text-light-50">✨ Tidak ada tugas ditemukan. Mulai buat tugas pertamamu!</p>
        </div>
        @endforelse
    </div>
</div>

<style>
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 0 15px rgba(13,110,253,0.25);
    }
    .hover-glow:hover {
        border-color: #0d6efd;
        box-shadow: 0 0 15px rgba(13,110,253,0.25);
        transition: 0.3s ease;
    }
    .fade-in {
        animation: fadeIn 0.6s ease forwards;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .progress-bar {
        transition: width 0.6s ease-in-out;
    }
    .btn-outline-light:hover {
        background-color: #58a6ff;
        color: #0d1117 !important;
        border-color: #58a6ff;
    }
    /* Biar placeholder tetap terlihat di tema gelap */
    .form-control::placeholder {
        color: #bbb !important;
        opacity: 1; /* biar gak transparan */
    }



</style>
@endsection
