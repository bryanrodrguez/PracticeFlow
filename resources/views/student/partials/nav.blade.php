<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}" href="{{ route('student.dashboard') }}">
        <i class="bi bi-house-door"></i> Inicio
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('student.logbooks.*') ? 'active' : '' }}" href="{{ route('student.logbooks.index') }}">
        <i class="bi bi-journal-text"></i> Mis bitácoras
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('student.inquiries.*') ? 'active' : '' }}" href="{{ route('student.inquiries.index') }}">
        <i class="bi bi-chat-left-text"></i> Consultas
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('student.practice.*', 'practices.*') ? 'active' : '' }}" href="{{ route('student.practice.index') }}">
        <i class="bi bi-file-earmark-pdf"></i> Mi práctica
    </a>
</li>
