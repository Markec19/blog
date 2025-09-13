@extends('layouts.blog')

@section('title', 'Create Post')

@section('header')
  <h2 class="font-semibold text-xl">Create Post</h2>
@endsection

@section('content')
  <div class="max-w-3xl mx-auto">
    @if ($errors->any())
      <div class="mb-4 p-3 bg-red-50 text-red-700 rounded">
        <ul class="list-disc list-inside">
          @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('posts.store') }}" class="space-y-4">
      @csrf
      <div>
        <label class="block text-sm font-medium">Title</label>
        <input name="title" value="{{ old('title') }}" class="mt-1 w-full border rounded p-2" required>
      </div>
      <div>
        <label class="block text-sm font-medium">Content</label>
        <textarea name="content" rows="8" class="mt-1 w-full border rounded p-2" required>{{ old('content') }}</textarea>
      </div>
      <button class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
    </form>
  </div>
@endsection
