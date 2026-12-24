@extends('layouts.app')

@section('title', 'Add Room')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('rooms.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                &larr; Back to Rooms Directory
            </a>
            <h1 class="text-2xl font-bold text-slate-900 mt-2">Add New Room</h1>
            <p class="text-sm text-slate-500 mt-1">Register a physical room and link it to a room category.</p>
        </div>

        <form method="POST" action="{{ route('rooms.store') }}"
              class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            @csrf

            @include('rooms._form')

            <div class="flex items-center justify-end gap-3 mt-6 pt-6 border-t border-slate-200">
                <a href="{{ route('rooms.index') }}"
                   class="px-4 py-2.5 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Cancel
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition cursor-pointer">
                    Create Room
                </button>
            </div>
        </form>
    </div>
@endsection