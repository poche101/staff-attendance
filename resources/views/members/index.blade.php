@extends('layouts.app')
@section('title', 'Members')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
  <div class="text-sm text-gray-500">{{ $members->where('active', true)->count() }} active members, copied from iPerform.</div>
  <form method="POST" action="{{ route('members.sync') }}">
    @csrf
    <button class="bg-[#3C3489] text-white px-4 py-2 rounded-lg text-sm hover:bg-[#26215C]"><i class="ti ti-refresh"></i> Sync staff from iPerform</button>
  </form>
</div>
<div class="bg-white border border-[#e0daf5] rounded-xl overflow-x-auto">
  <table class="w-full text-sm">
    <thead class="bg-[#f5f0ff] text-[11px] uppercase text-[#534AB7]"><tr><th class="text-left px-4 py-2">Name</th><th class="text-left px-4 py-2">Department</th><th class="text-left px-4 py-2">Designation</th><th class="text-left px-4 py-2">Status</th></tr></thead>
    <tbody>
      @forelse($members as $m)
      <tr class="border-t border-[#f0edf8] {{ $m->active ? '' : 'opacity-50' }}">
        <td class="px-4 py-2 font-medium">{{ $m->name }}</td>
        <td class="px-4 py-2 text-gray-500">{{ $m->department }}</td>
        <td class="px-4 py-2 text-gray-500">{{ $m->designation }}</td>
        <td class="px-4 py-2">{{ $m->active ? 'Active' : 'Left iPerform' }}</td>
      </tr>
      @empty
      <tr><td colspan="4" class="px-4 py-6 text-center text-gray-400">No members yet. Click "Sync staff from iPerform".</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
