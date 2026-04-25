@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Notes App</h1>
    <a href="{{ route('notes.showNote') }}" class="bg-blue-600 text-white px-4 mb-4 py-2 rounded inline-block">
        Home
    </a>
    <form method="POST" action="/notes" class="mb-4 space-y-2 bg-white p-3 rounded shadow mb-2">
        @csrf
        <input name="title" placeholder="Title"
            class="w-full border p-2 rounded">
        <textarea name="content" placeholder="Content"
            class="w-full border p-2 rounded"></textarea>
        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Add Note
        </button>
    </form>

    @foreach($notes as $note)
        <div class="bg-white p-3 rounded shadow mb-2">
            <h2 class="font-bold">{{ $note->title }}</h2>
            <p>{{ $note->content }}</p>

            <form method="POST" action="/notes/{{ $note->id }}" class="mt-2">
                @csrf
                @method('DELETE')
                <button class="bg-red-600 text-white px-4 py-2 rounded">
                    Delete
                </button>
            </form>
        </div>
    @endforeach
</div>
@endsection