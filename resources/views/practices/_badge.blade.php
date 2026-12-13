<span class="badge text-bg-{{ $practice->status->color() }}">{{ $practice->status->label() }}</span>
@if ($practice->isOverdue())
    <span class="badge text-bg-danger">Plazo vencido</span>
@endif
