<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Attendance') · Staff Attendance</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
</head>
<body class="bg-[#f7f5fd] text-gray-800 min-h-screen">
@php
  $nav = [
    ['dashboard', 'Dashboard', 'ti-layout-dashboard', false],
    ['sessions.index', 'Sessions', 'ti-calendar-event', false],
    ['members.index', 'Members', 'ti-users', true],
    ['reports.index', 'Monthly report', 'ti-chart-bar', true],
    ['users.index', 'Users', 'ti-user-cog', true],
  ];
@endphp
<header class="bg-[#3C3489] text-white">
  <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
    <div class="font-bold text-lg flex items-center gap-2"><i class="ti ti-checklist"></i> Staff Attendance</div>
    <form method="POST" action="{{ route('logout') }}" class="flex items-center gap-3 text-sm">
      @csrf
      <span class="hidden sm:inline text-white/70">{{ auth()->user()->name }}{{ auth()->user()->isAdmin() ? ' (admin)' : '' }}</span>
      <button class="bg-white/10 hover:bg-white/20 rounded-lg px-3 py-1.5">Log out</button>
    </form>
  </div>
  <nav class="max-w-6xl mx-auto px-4 flex gap-1 overflow-x-auto text-sm">
    @foreach($nav as [$route, $label, $icon, $adminOnly])
      @continue($adminOnly && !auth()->user()->isAdmin())
      <a href="{{ route($route) }}" class="px-3 py-2 whitespace-nowrap rounded-t-lg {{ request()->routeIs(explode('.', $route)[0].'*') ? 'bg-[#f7f5fd] text-[#3C3489] font-medium' : 'text-white/80 hover:bg-white/10' }}">
        <i class="ti {{ $icon }}"></i> {{ $label }}
      </a>
    @endforeach
  </nav>
</header>

<main class="max-w-6xl mx-auto px-4 py-6">
  @if(session('success'))<div class="mb-4 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-sm text-green-700">{{ session('success') }}</div>@endif
  @if(session('error'))<div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">{{ session('error') }}</div>@endif
  @if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
      <ul class="list-disc pl-4">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif
  @yield('content')
</main>
@stack('scripts')
</body>
</html>
