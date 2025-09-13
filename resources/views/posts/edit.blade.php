@extends('layouts.blog')

@section('title', 'Edit Post')

@section('header')
  <h2 class="font-semibold text-xl">Edit Post</h2>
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

    <form method="POST" action="{{ route('posts.update', $post) }}" class="space-y-4">
      @csrf
      @method('PUT')

      <div>
        <label class="block text-sm font-medium">Title</label>
        <input name="title" value="{{ old('title', $post->title) }}" class="mt-1 w-full border rounded p-2" required>
      </div>
      <div>
        <label class="block text-sm font-medium">Content</label>
        <textarea name="content" rows="8" class="mt-1 w-full border rounded p-2" required>{{ old('content', $post->content) }}</textarea>
      </div>

      <div class="flex items-center gap-2">
        <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
        <a href="{{ route('posts.show', $post) }}" class="px-4 py-2 border rounded">Cancel</a>
      </div>
    </form>
  </div>
@endsection
