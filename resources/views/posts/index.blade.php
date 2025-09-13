@extends('layouts.blog')

@section('title', 'Posts')

@section('header')
  <div class="flex items-center justify-between">
    <h2 class="font-semibold text-xl">Posts</h2>
    @auth
      <a href="{{ route('posts.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">New Post</a>
    @endauth
  </div>
@endsection

@section('content')
  <div class="max-w-5xl mx-auto space-y-4">
    @if (session('status'))
      <div class="p-3 bg-green-50 text-green-700 rounded">{{ session('status') }}</div>
    @endif

    @forelse ($posts as $post)
      <article class="p-4 bg-white shadow rounded">
        <h3 class="text-lg font-semibold">
          <a href="{{ route('posts.show', $post) }}" class="hover:underline">{{ $post->title }}</a>
        </h3>
        <p class="text-sm text-gray-500">
          by <a href="{{ route('users.posts', $post->user) }}" class="hover:underline">
               {{ $post->user->name }}
             </a>
          • {{ $post->created_at->diffForHumans() }}
        </p>        
        <p class="mt-2 text-gray-700">
          {{ \Illuminate\Support\Str::limit($post->content, 160) }}
        </p>
        <div class="mt-3">
          <a href="{{ route('posts.show', $post) }}" class="text-sm px-3 py-1.5 border rounded hover:bg-gray-50">Read more</a>
        </div>
      </article>
    @empty
      <p class="text-gray-600">There are no posts currently.</p>
    @endforelse

    <div>{{ $posts->links() }}</div>
  </div>
@endsection
