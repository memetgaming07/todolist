<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Productivity Dashboard')</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Icons & Fonts -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    /* === GLOBAL DARK THEME === */
    body {
      background-color: #0d1117;
      color: #e6e6e6;
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* === NAVBAR === */
    .navbar {
      background-color: #161b22 !important;
      border-bottom: 1px solid #30363d;
      backdrop-filter: blur(8px);
    }
    .navbar-brand {
      color: #58a6ff !important;
      font-weight: 600;
      letter-spacing: 0.5px;
    }
    .nav-link {
      color: #c9d1d9 !important;
      transition: color 0.3s;
    }
    .nav-link:hover,
    .nav-link.active {
      color: #58a6ff !important;
    }

    /* === CARDS & COMPONENTS === */
    .card {
      background-color: #1c1f26;
      border: 1px solid #30363d;
      border-radius: 12px;
    }
    .alert {
      border-radius: 10px;
    }

    /* === BUTTONS === */
    .btn-primary {
      background-color: #238636;
      border: none;
    }
    .btn-primary:hover {
      background-color: #2ea043;
    }
    .btn-outline-primary {
      color: #58a6ff;
      border-color: #58a6ff;
    }
    .btn-outline-primary:hover {
      background-color: #58a6ff;
      color: #0d1117;
    }

    /* === FOOTER === */
    footer {
      background-color: #161b22;
      color: #8b949e;
      text-align: center;
      padding: 20px 0;
      border-top: 1px solid #30363d;
      font-size: 0.9rem;
      margin-top: auto;
    }

    /* === ANIMASI & INTERAKSI === */
    .hover-glow:hover {
      box-shadow: 0 0 15px rgba(88,166,255,0.25);
      transition: 0.3s ease;
    }
    .fade-in {
      animation: fadeIn 0.5s ease forwards;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}">
        <i class="bi bi-clipboard-check me-2 text-info"></i> Productivity
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarMenu">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
              <i class="bi bi-house-door me-1"></i> Tentang kami
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('tasks.index') ? 'active' : '' }}" href="{{ route('tasks.index') }}">
              <i class="bi bi-list-task me-1"></i> Tugas
            </a>
          </li>
        </ul>

        <ul class="navbar-nav ms-auto align-items-lg-center">
          @auth
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
              </a>
              <ul class="dropdown-menu dropdown-menu-dark">
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-gear me-2"></i> Profil</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i> Keluar</button>
                  </form>
                </li>
              </ul>
            </li>
          @else
            <li class="nav-item"><a class="nav-link btn btn-outline-primary px-3 py-1 ms-2" href="{{ route('login') }}">Login</a></li>
          @endauth
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="container py-5 fade-in">
    @if(session('success'))
      <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
    @endif

    @yield('content')
  </div>

  <!-- Footer -->
  <footer>
    © {{ date('Y') }} Productivity Dashboard — Dibangun dengan ❤️ menggunakan Laravel
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
