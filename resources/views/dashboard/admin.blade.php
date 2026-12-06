@extends('layouts.app')

@section('title', 'Dashboard Admin - Web Kelas')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    @include('dashboard.partials.system-overview')

    @include('dashboard._birthdays')

    @include('dashboard._spotify')
</div>
@endsection
