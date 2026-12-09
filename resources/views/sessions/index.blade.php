@extends('layouts.app')
@section('title', 'Sessions')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
  <form method="GET" class="flex flex-wrap items-center gap-2">
    <input type="month" name="month" value="{{ $month }}" onchange="this.form.submit()" class="px-3 py-2 border border-[#e0daf5] rounded-lg text-sm bg-white">
    <select name="type" onchange="this.form.submit()" class="px-3 py-2 border border-[#e0daf5] rounded-lg text-sm bg-white">
      <option value="">All types</option>
      @foreach(\App\Models\MeetingSession::TYPES as $k => $l)<option value="{{ $k }}" {{ request('type') === $k ? 'selected' : '' }}>{{ $l }}</option>@endforeach
    </select>
  </form>
  <a href="{{ route('sessions.create') }}" class="bg-[#3C3489] text-white px-4 py-2 rounded-lg text-sm hover:bg-[#26215C]"><i class="ti ti-plus"></i> New session</a>
</div>
@include('sessions.table', ['sessions' => $sessions])
@endsection
