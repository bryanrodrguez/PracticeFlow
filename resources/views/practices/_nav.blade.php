@switch(auth()->user()->role)
    @case(\App\Enums\Role::Admin) @include('admin.partials.nav') @break
    @case(\App\Enums\Role::Student) @include('student.partials.nav') @break
    @case(\App\Enums\Role::Supervisor) @include('supervisor._nav') @break
    @default <li class="nav-item"><a class="nav-link {{ request()->routeIs('career-head.*', 'practices.*') ? 'active' : '' }}" href="{{ route('career-head.dashboard') }}"><i class="bi bi-clipboard-check"></i> Prácticas</a></li>
@endswitch
