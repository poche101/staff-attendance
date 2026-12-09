@extends('layouts.app')
@section('title', 'Monthly report')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
  <form method="GET" class="flex items-center gap-2">
    <input type="month" name="month" value="{{ $month }}" onchange="this.form.submit()" class="px-3 py-2 border border-[#e0daf5] rounded-lg text-sm bg-white">
  </form>
  <form method="POST" action="{{ route('reports.push') }}" onsubmit="return confirm('Send {{ $month }} attendance to iPerform and update Section 7?')">
    @csrf
    <input type="hidden" name="month" value="{{ $month }}">
    <button class="bg-[#3C3489] text-white px-4 py-2 rounded-lg text-sm hover:bg-[#26215C]"><i class="ti ti-send"></i> Send to iPerform</button>
  </form>
</div>

<div class="mb-4 px-4 py-3 rounded-lg bg-blue-50 border border-blue-200 text-sm text-blue-700">Chapel is scored out of {{ config('attendance.chapel_expected') }} a month and the book club out of {{ config('attendance.book_club_expected') }} (attended ÷ expected × 100), so send to iPerform at the end of the month, not part-way through.</div>

@if($pending)
<div class="mb-4 px-4 py-3 rounded-lg bg-amber-50 border border-amber-200 text-sm text-amber-700">
  {{ $pending }} {{ \Illuminate\Support\Str::plural('session', $pending) }} this month {{ $pending === 1 ? 'has' : 'have' }} no saved register yet and {{ $pending === 1 ? 'is' : 'are' }} not counted.
</div>
@endif

<div class="bg-white border border-[#e0daf5] rounded-xl overflow-x-auto mb-6">
  <table class="w-full text-sm">
    <thead class="bg-[#f5f0ff] text-[11px] uppercase text-[#534AB7]">
      <tr>
        <th class="text-left px-4 py-2">Member</th>
        @foreach($types as $label)<th class="text-center px-4 py-2">{{ $label }}</th>@endforeach
      </tr>
    </thead>
    <tbody>
      @foreach($rows as $row)
      <tr class="border-t border-[#f0edf8]">
        <td class="px-4 py-2"><div class="font-medium">{{ $row['member']->name }}</div><div class="text-[11px] text-gray-400">{{ $row['member']->department }}</div></td>
        @foreach($types as $key => $label)
          @php $t = $row['types'][$key]; @endphp
          <td class="px-4 py-2 text-center">
            @if($t['total'])
              <span class="font-semibold">{{ $t['attended'] }}/{{ $t['total'] }}</span>
              <span class="text-[11px] text-gray-400">· {{ $t['percent'] }}% · {{ $t['score'] }}/10</span>
            @else <span class="text-gray-300">—</span> @endif
          </td>
        @endforeach
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

<div class="font-semibold text-gray-800 mb-2 text-sm">Recent pushes to iPerform</div>
<div class="bg-white border border-[#e0daf5] rounded-xl divide-y divide-[#f0edf8] text-sm">
  @forelse($logs as $log)
  <div class="px-4 py-2 flex flex-wrap justify-between gap-2">
    <span class="{{ $log->ok ? 'text-green-700' : 'text-red-600' }}">{{ $log->ok ? 'Sent' : 'Failed' }} · {{ $log->month }} · {{ $log->message }}</span>
    <span class="text-gray-400 text-xs">{{ $log->created_at->format('d M Y H:i') }}</span>
  </div>
  @empty
  <div class="px-4 py-3 text-gray-400">Nothing sent yet.</div>
  @endforelse
</div>
@endsection
