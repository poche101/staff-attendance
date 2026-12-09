@extends('layouts.app')
@section('title', $session->title)
@section('content')
<div class="flex flex-wrap items-start justify-between gap-3 mb-4">
  <div>
    <div class="text-xs text-gray-400 uppercase">{{ $session->typeLabel() }} · {{ $session->date->format('d M Y') }} · {{ $session->department ?: 'All staff' }}</div>
    <div class="text-xl font-bold text-gray-900">{{ $session->title }}</div>
  </div>
  <div class="flex gap-2">
    <form method="POST" action="{{ route('sessions.cancel', $session) }}" onsubmit="return confirm('{{ $session->cancelled ? 'Bring this session back?' : 'No meeting held? Cancel it so it does not count for anyone.' }}')">
      @csrf
      <button class="text-sm border border-amber-300 text-amber-700 rounded-lg px-3 py-1.5 hover:bg-amber-50">{{ $session->cancelled ? 'Restore session' : 'Cancel session (no meeting)' }}</button>
    </form>
    <form method="POST" action="{{ route('sessions.destroy', $session) }}" onsubmit="return confirm('Delete this session and its register?')">
      @csrf @method('DELETE')
      <button class="text-sm text-red-600 border border-red-200 rounded-lg px-3 py-1.5 hover:bg-red-50"><i class="ti ti-trash"></i> Delete</button>
    </form>
  </div>
</div>

@if($session->cancelled)
  <div class="bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-600">This session is cancelled, so it does not count for anyone.</div>
@elseif($members->isEmpty())
  <div class="bg-amber-50 border border-amber-200 rounded-lg px-4 py-3 text-sm text-amber-700">No members to mark. An admin needs to sync the staff list from iPerform first (Members page).</div>
@else
<form method="POST" action="{{ route('sessions.register', $session) }}" x-data="register()">
  @csrf
  <div class="flex flex-wrap items-center gap-2 mb-3 text-sm">
    <button type="button" @click="setAll('present')" class="border border-[#7F77DD] text-[#3C3489] rounded-lg px-3 py-1.5 hover:bg-[#eeedfe]">Mark all present</button>
    <button type="button" @click="setAll('absent')" class="border border-gray-300 text-gray-600 rounded-lg px-3 py-1.5 hover:bg-gray-50">Mark all absent</button>
    <input type="search" x-model="q" placeholder="Search name…" class="px-3 py-1.5 border border-[#e0daf5] rounded-lg bg-white">
    <span class="text-gray-400 ml-auto">Everyone starts as absent. Tap the people who came.</span>
  </div>

  <div class="bg-white border border-[#e0daf5] rounded-xl divide-y divide-[#f0edf8]">
    @foreach($members as $m)
    @php $cur = $existing[$m->id] ?? null; @endphp
    <div class="px-4 py-2.5 flex flex-wrap items-center justify-between gap-2" x-show="match({{ json_encode(strtolower($m->name)) }})">
      <div>
        <div class="font-medium text-sm">{{ $m->name }}</div>
        <div class="text-[11px] text-gray-400">{{ $m->department }}</div>
      </div>
      <div class="flex gap-1">
        @foreach($statuses as $val => $label)
        <label>
          <input type="radio" class="sr-only peer" name="status[{{ $m->id }}]" value="{{ $val }}" {{ ($cur ?? 'absent') === $val ? 'checked' : '' }}>
          <span class="block text-xs px-2.5 py-1.5 rounded-lg border border-[#e0daf5] cursor-pointer text-gray-600 hover:bg-[#f5f0ff]
            {{ $val === 'present' ? 'peer-checked:bg-green-600 peer-checked:text-white peer-checked:border-green-600' : '' }}
            {{ $val === 'late' ? 'peer-checked:bg-amber-500 peer-checked:text-white peer-checked:border-amber-500' : '' }}
            {{ $val === 'absent' ? 'peer-checked:bg-red-600 peer-checked:text-white peer-checked:border-red-600' : '' }}
            {{ $val === 'excused' ? 'peer-checked:bg-gray-500 peer-checked:text-white peer-checked:border-gray-500' : '' }}">{{ $label }}</span>
        </label>
        @endforeach
      </div>
    </div>
    @endforeach
  </div>

  <div class="mt-4 flex items-center gap-3">
    <button class="bg-[#3C3489] text-white px-5 py-2.5 rounded-lg text-sm font-medium hover:bg-[#26215C]"><i class="ti ti-device-floppy"></i> Save register</button>
    <span class="text-xs text-gray-400">Late counts as present. Excused is left out of the person's total.</span>
  </div>
</form>
@endif
@endsection

@push('scripts')
<script>
function register() {
  return {
    q: '',
    match(name) { return !this.q || name.includes(this.q.toLowerCase()); },
    setAll(val) { document.querySelectorAll('input[type=radio][value=' + val + ']').forEach(r => r.checked = true); },
  };
}
</script>
@endpush
