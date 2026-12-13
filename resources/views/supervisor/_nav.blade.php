<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('supervisor.dashboard') ? 'active' : '' }}" href="{{ route('supervisor.dashboard') }}">
        <i class="bi bi-speedometer2"></i> Inicio
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('supervisor.students.index', 'supervisor.students.logbooks.*', 'supervisor.logbooks.*', 'practices.*') ? 'active' : '' }}" href="{{ route('supervisor.students.index') }}">
        <i class="bi bi-people"></i> Mis Alumnos
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('supervisor.students.available') ? 'active' : '' }}" href="{{ route('supervisor.students.available') }}">
        <i class="bi bi-person-plus"></i> Agregar Alumnos
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('supervisor.inquiries.*') ? 'active' : '' }}" href="{{ route('supervisor.inquiries.index') }}">
        <i class="bi bi-chat-dots"></i> Consultas
    </a>
</li>
