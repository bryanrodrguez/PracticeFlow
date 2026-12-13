@extends('layouts.app')
@section('title', 'Prácticas de mis carreras')
@section('nav') @include('practices._nav') @endsection
@section('content')
@php
    $pending = $practices->filter(fn ($p) => in_array($p->status, [\App\Enums\PracticeStatus::Requested, \App\Enums\PracticeStatus::UnderReview], true));
@endphp
<h1 class="h3 mb-3">Por resolver ({{ $pending->count() }})</h1>
<div class="card mb-4">@include('practices._table', ['practices' => $pending])</div>
<h2 class="h4 mb-3">Todas las prácticas</h2>
<div class="card">@include('practices._table', ['practices' => $practices])</div>
@endsection
