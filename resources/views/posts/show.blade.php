@extends('layouts.blog')

@section('title', $post->title)

@section('header')
  <div class="flex items-start justify-between gap-3">
    <h2 class="font-semibold text-xl">{{ $post->title }}</h2>

    <div class="flex items-center gap-2">
      <a href="{{ route('posts.index') }}"
         class="px-3 py-1.5 border rounded hover:bg-gray-50">← Back</a>

      @can('update', $post)
        <a href="{{ route('posts.edit', $post) }}"
           class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded">Edit</a>
      @endcan

      @can('delete', $post)
        <form method="POST" action="{{ route('posts.destroy', $post) }}"
              onsubmit="return confirm('Are you sure you want to delete this post?')" class="inline-block">
          @csrf @method('DELETE')
          <button class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded">Delete</button>
        </form>
      @endcan
    </div>
  </div>
@endsection

@section('content')
  <div class="max-w-4xl mx-auto space-y-8">
    @if (session('status'))
      <div class="p-3 bg-green-50 text-green-700 rounded">{{ session('status') }}</div>
    @endif

    <div class="bg-white shadow rounded p-6 space-y-3">      
      <div class="prose max-w-none whitespace-pre-line">
        {{ $post->content }}
      </div>

      <p class="text-sm text-gray-500">
        by <a href="{{ route('users.posts', $post->user) }}" class="hover:underline">
             {{ $post->user->name }}
           </a>
        • {{ $post->created_at->toDayDateTimeString() }}
      </p>
    </div>

    <section class="space-y-4">
      <h3 class="text-lg font-semibold">Comments ({{ $post->comments->count() }})</h3>

      @forelse ($post->comments as $comment)
        <div class="bg-white shadow rounded p-4">
          <div class="flex items-start justify-between gap-2">
            <p class="text-sm text-gray-500">
              {{ $comment->user?->name ?? 'Anonymous' }} • {{ $comment->created_at->diffForHumans() }}
            </p>
            @can('delete', $comment)
              <form method="POST" action="{{ route('comments.destroy', $comment) }}"
                    onsubmit="return confirm('Are you sure you want to delete this comment?')" class="inline-block">
                @csrf @method('DELETE')
                <button class="px-2.5 py-1 bg-red-600 hover:bg-red-700 text-white text-xs rounded">
                  Delete
                </button>
              </form>
            @endcan
          </div>
          <p class="mt-2 whitespace-pre-line">{{ $comment->comment }}</p>
        </div>
      @empty
        <p class="text-gray-600">There are no comments on this post.</p>
      @endforelse
    </section>

    <section class="bg-white shadow rounded p-4">
      <h4 class="font-semibold mb-2">Add a comment</h4>
      @if ($errors->any())
        <div class="mb-3 p-3 bg-rose-50 text-rose-700 rounded">
          <ul class="list-disc list-inside">
            @foreach ($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('comments.store', $post) }}" class="space-y-3">
        @csrf
        <textarea name="comment" rows="4" class="w-full border rounded p-2" required>{{ old('comment') }}</textarea>
        <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">Submit</button>
      </form>
    </section>
  </div>
@endsection

