<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('admin.dashboard') }}">
        <i class="bi bi-speedometer2"></i> Panel
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.users.index') }}">
        <i class="bi bi-people"></i> Usuarios
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.companies.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.companies.index') }}">
        <i class="bi bi-building"></i> Centros de práctica
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.settings.index') ? 'active fw-semibold' : '' }}" href="{{ route('admin.settings.index') }}">
        <i class="bi bi-gear"></i> Configuración
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.import.create') ? 'active fw-semibold' : '' }}" href="{{ route('admin.import.create') }}">
        <i class="bi bi-upload"></i> Importar
    </a>
</li>
