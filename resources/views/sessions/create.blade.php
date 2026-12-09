@extends('layouts.app')
@section('title', 'New session')
@section('content')
<form method="POST" action="{{ route('sessions.store') }}" class="max-w-xl bg-white border border-[#e0daf5] rounded-xl p-5 space-y-4">
  @csrf
  <div class="font-semibold text-gray-800">New session</div>
  <div>
    <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Type</label>
    <select name="type" required class="w-full px-3 py-2.5 border border-[#e0daf5] rounded-lg text-sm">
      @foreach(\App\Models\MeetingSession::TYPES as $k => $l)<option value="{{ $k }}" {{ old('type') === $k ? 'selected' : '' }}>{{ $l }}</option>@endforeach
    </select>
    <div class="text-[11px] text-gray-400 mt-1">Daily chapel (Mon-Fri, Tuesday included) and the Tuesday Blue Elite Book Club are created automatically. Add department or group meetings here: they are not weekly and count towards Section 7 row 5. "Other" does not count.</div>
  </div>
  <div>
    <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Title</label>
    <input name="title" value="{{ old('title') }}" required placeholder="e.g. Wednesday chapel service" class="w-full px-3 py-2.5 border border-[#e0daf5] rounded-lg text-sm">
  </div>
  <div>
    <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Date</label>
    <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}" required class="w-full px-3 py-2.5 border border-[#e0daf5] rounded-lg text-sm">
  </div>
  <div>
    <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Who attends</label>
    <select name="department" class="w-full px-3 py-2.5 border border-[#e0daf5] rounded-lg text-sm">
      @if(auth()->user()->isAdmin() || !auth()->user()->department)<option value="">All staff</option>@endif
      @foreach($departments as $d)<option value="{{ $d }}" {{ old('department') === $d ? 'selected' : '' }}>{{ $d }} only</option>@endforeach
    </select>
    <div class="text-[11px] text-gray-400 mt-1">Pick a department for a Dept./Group meeting; leave "All staff" for chapel.</div>
  </div>
  <button class="bg-[#3C3489] text-white px-5 py-2.5 rounded-lg text-sm font-medium hover:bg-[#26215C]">Create and mark register</button>
</form>
@endsection
