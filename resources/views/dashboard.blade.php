@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
  @foreach([['Active members', $members, 'ti-users'], ['Sessions this month', $thisMonth, 'ti-calendar-event'], ['Registers not marked', $unmarked, 'ti-alert-circle']] as [$l, $v, $i])
  <div class="bg-white border border-[#e0daf5] rounded-xl p-4">
    <div class="text-xs text-gray-400 uppercase"><i class="ti {{ $i }}"></i> {{ $l }}</div>
    <div class="text-2xl font-bold text-[#3C3489] mt-1">{{ $v }}</div>
  </div>
  @endforeach
  <div class="bg-white border border-[#e0daf5] rounded-xl p-4">
    <div class="text-xs text-gray-400 uppercase"><i class="ti ti-refresh"></i> Last push to iPerform</div>
    @if($lastSync)
      <div class="text-sm mt-1 {{ $lastSync->ok ? 'text-green-700' : 'text-red-600' }}">{{ $lastSync->ok ? 'Sent' : 'Failed' }} · {{ $lastSync->created_at->diffForHumans() }}</div>
    @else
      <div class="text-sm mt-1 text-gray-400">Not yet</div>
    @endif
  </div>
</div>

<div class="flex items-center justify-between mb-3">
  <div class="font-semibold text-gray-800">Recent sessions</div>
  <a href="{{ route('sessions.create') }}" class="bg-[#3C3489] text-white px-4 py-2 rounded-lg text-sm hover:bg-[#26215C]"><i class="ti ti-plus"></i> New session</a>
</div>
@include('sessions.table', ['sessions' => $sessions])
@endsection
