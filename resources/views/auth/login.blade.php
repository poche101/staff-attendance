<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Log in · Staff Attendance</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f7f5fd] min-h-screen flex items-center justify-center px-4">
  <form method="POST" action="{{ route('login') }}" class="w-full max-w-sm bg-white border border-[#e0daf5] rounded-2xl p-6 shadow-sm">
    @csrf

    {{-- Logo: put your file at public/images/logo.png (it is hidden automatically if the file is missing) --}}
    <div class="flex justify-center mb-4">
      <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-20 w-auto object-contain" onerror="this.parentElement.style.display='none'">
    </div>

    <div class="text-xl font-bold text-[#3C3489] mb-1 text-center">Staff Attendance</div>
    <div class="text-sm text-gray-500 mb-5 text-center">Log in to mark registers.</div>
    @if($errors->any())<div class="mb-3 text-sm text-red-600">{{ $errors->first() }}</div>@endif
    <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Username</label>
    <input name="username" value="{{ old('username') }}" autofocus required class="w-full mb-3 px-3 py-2.5 border border-[#e0daf5] rounded-lg text-sm focus:outline-none focus:border-[#7F77DD]">
    <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Password</label>
    <input type="password" name="password" required class="w-full mb-3 px-3 py-2.5 border border-[#e0daf5] rounded-lg text-sm focus:outline-none focus:border-[#7F77DD]">
    <label class="flex items-center gap-2 text-sm text-gray-600 mb-4"><input type="checkbox" name="remember"> Keep me logged in</label>
    <button class="w-full bg-[#3C3489] text-white rounded-lg py-2.5 text-sm font-medium hover:bg-[#26215C]">Log in</button>
  </form>
</body>
</html>
