<nav class="bg-white border-b">
  <div class="max-w-7xl mx-auto px-4 h-14 flex items-center justify-between">
    <div class="flex items-center gap-4">
      <a href="{{ route('posts.index') }}" class="font-semibold">Blog</a>

      <a href="{{ route('posts.index') }}"
         class="text-sm hover:underline {{ request()->routeIs('posts.index') ? 'font-semibold' : '' }}">
        All Posts
      </a>

      @auth
        <a href="{{ route('users.posts', auth()->user()) }}"
           class="text-sm hover:underline {{ request()->routeIs('users.posts') ? 'font-semibold' : '' }}">
          My Posts
        </a>
      @endauth
    </div>

    <div class="flex items-center gap-3">
      @auth
        <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="text-sm px-3 py-1 bg-gray-800 hover:bg-gray-900 text-white rounded">Logout</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="text-sm hover:underline">Login</a>
      @endauth
    </div>
  </div>
</nav>

