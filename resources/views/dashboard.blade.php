@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
        <h1 class="text-2xl font-bold text-slate-900">Welcome, {{ Auth::user()->name }}!</h1>
        <p class="text-slate-600 mt-2">
            Authentication and route protection are live. Next, we will build full CRUD management for
            <strong>Room Types</strong> and <strong>Rooms</strong> and wire live hotel statistics right here.
        </p>
    </div>
@endsection