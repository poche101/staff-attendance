@extends('layouts.app')
@section('title', 'Users')
@section('content')
<div class="grid md:grid-cols-3 gap-5">
  <form method="POST" action="{{ route('users.store') }}" class="bg-white border border-[#e0daf5] rounded-xl p-4 space-y-3 h-fit">
    @csrf
    <div class="font-semibold text-gray-800">Add organiser / admin</div>
    <input name="name" placeholder="Full name" required class="w-full px-3 py-2 border border-[#e0daf5] rounded-lg text-sm">
    <input name="username" placeholder="Username" required class="w-full px-3 py-2 border border-[#e0daf5] rounded-lg text-sm">
    <input type="password" name="password" placeholder="Password (min 8)" required class="w-full px-3 py-2 border border-[#e0daf5] rounded-lg text-sm">
    <select name="role" class="w-full px-3 py-2 border border-[#e0daf5] rounded-lg text-sm">
      <option value="organiser">Organiser</option><option value="admin">Admin</option>
    </select>
    <select name="department" class="w-full px-3 py-2 border border-[#e0daf5] rounded-lg text-sm">
      <option value="">All departments (chapel, any session)</option>
      @foreach($departments as $d)<option value="{{ $d }}">{{ $d }} only</option>@endforeach
    </select>
    <button class="w-full bg-[#3C3489] text-white rounded-lg py-2 text-sm hover:bg-[#26215C]">Add user</button>
  </form>
  <div class="md:col-span-2 bg-white border border-[#e0daf5] rounded-xl overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-[#f5f0ff] text-[11px] uppercase text-[#534AB7]"><tr><th class="text-left px-4 py-2">Name</th><th class="text-left px-4 py-2">Username</th><th class="text-left px-4 py-2">Role</th><th class="text-left px-4 py-2">Department</th><th></th></tr></thead>
      <tbody>
        @foreach($users as $u)
        <tr class="border-t border-[#f0edf8]">
          <td class="px-4 py-2 font-medium">{{ $u->name }}</td>
          <td class="px-4 py-2 text-gray-500">{{ $u->username }}</td>
          <td class="px-4 py-2">{{ ucfirst($u->role) }}</td>
          <td class="px-4 py-2 text-gray-500">{{ $u->department ?: 'All' }}</td>
          <td class="px-4 py-2 text-right">
            @if($u->id !== auth()->id())
            <form method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Delete {{ $u->name }}?')">@csrf @method('DELETE')<button class="text-red-600 text-xs hover:underline">Delete</button></form>
            @endif
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
