<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PracticeFlow') — PracticeFlow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
@auth
    @php
        $user = auth()->user();
        $initials = mb_strtoupper(mb_substr($user->name, 0, 1).mb_substr($user->last_name ?: $user->name, 0, 1));
    @endphp
    <div class="app-shell">
        <aside class="app-sidebar" aria-label="Navegación principal">
            <a class="sidebar-brand" href="{{ route($user->role->homeRoute()) }}">
                <span class="brand-mark"><i class="bi bi-journal-check"></i></span>
                <span>
                    <span class="brand-title">PracticeFlow</span>
                    <span class="brand-subtitle">Gestión de Prácticas</span>
                </span>
            </a>

            <ul class="sidebar-nav">
                @yield('nav')
            </ul>

            <div class="sidebar-footer">
                <div class="user-chip">
                    <span class="user-avatar" aria-hidden="true">{{ $initials }}</span>
                    <div class="user-meta">
                        <div class="user-name" title="{{ $user->fullName() }}">{{ $user->fullName() }}</div>
                        <div class="user-role">{{ $user->role->label() }}</div>
                    </div>
                </div>
                <div class="sidebar-actions">
                    <a class="btn-sidebar" href="{{ route('password.edit') }}">
                        <i class="bi bi-key"></i> Clave
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="d-flex flex-fill">
                        @csrf
                        <button type="submit" class="btn-sidebar">
                            <i class="bi bi-box-arrow-right"></i> Salir
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="app-workspace">
            <header class="app-topbar-mobile">
                <a class="d-inline-flex align-items-center gap-2 text-decoration-none text-white fw-semibold" href="{{ route($user->role->homeRoute()) }}">
                    <span class="brand-mark" style="width: 28px; height: 28px; font-size: 0.9rem;"><i class="bi bi-journal-check"></i></span>
                    PracticeFlow
                </a>
                <button class="btn btn-sm btn-outline-light" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" aria-label="Abrir menú">
                    <i class="bi bi-list fs-5"></i>
                </button>
            </header>

            <div class="offcanvas offcanvas-start offcanvas-sidebar" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
                <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
                    <span class="fw-semibold" id="mobileSidebarLabel">PracticeFlow</span>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
                </div>
                <div class="offcanvas-body d-flex flex-column p-0">
                    <ul class="sidebar-nav">
                        @yield('nav')
                    </ul>
                    <div class="sidebar-footer">
                        <div class="user-chip">
                            <span class="user-avatar" aria-hidden="true">{{ $initials }}</span>
                            <div class="user-meta">
                                <div class="user-name">{{ $user->fullName() }}</div>
                                <div class="user-role">{{ $user->role->label() }}</div>
                            </div>
                        </div>
                        <div class="sidebar-actions">
                            <a class="btn-sidebar" href="{{ route('password.edit') }}">
                                <i class="bi bi-key"></i> Clave
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="d-flex flex-fill">
                                @csrf
                                <button type="submit" class="btn-sidebar">
                                    <i class="bi bi-box-arrow-right"></i> Salir
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <main class="app-main">
                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ session('status') }}</span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                @endif
                @if ($errors->any() && ! View::hasSection('hide-errors'))
                    <div class="alert alert-danger mb-4" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
@else
    <header class="guest-header">
        <div class="container d-flex align-items-center justify-content-between" style="max-width: var(--content-max);">
            <a class="guest-brand" href="{{ route('login') }}">
                <span class="brand-mark"><i class="bi bi-journal-check"></i></span>
                <span>PracticeFlow</span>
            </a>
            <span class="small text-muted">Sistema de Prácticas Profesionales</span>
        </div>
    </header>

    <main class="guest-main">
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif
        @if ($errors->any() && ! View::hasSection('hide-errors'))
            <div class="alert alert-danger mb-4" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
