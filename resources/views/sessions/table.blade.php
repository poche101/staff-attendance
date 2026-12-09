<div class="bg-white border border-[#e0daf5] rounded-xl overflow-x-auto">
  <table class="w-full text-sm">
    <thead class="bg-[#f5f0ff] text-[11px] uppercase text-[#534AB7]">
      <tr><th class="text-left px-4 py-2">Date</th><th class="text-left px-4 py-2">Session</th><th class="text-left px-4 py-2">Type</th><th class="text-left px-4 py-2">For</th><th class="text-left px-4 py-2">Register</th><th></th></tr>
    </thead>
    <tbody>
      @forelse($sessions as $s)
      <tr class="border-t border-[#f0edf8]">
        <td class="px-4 py-2 whitespace-nowrap">{{ $s->date->format('d M Y') }}</td>
        <td class="px-4 py-2 font-medium">{{ $s->title }}</td>
        <td class="px-4 py-2 text-gray-500">{{ $s->typeLabel() }}</td>
        <td class="px-4 py-2 text-gray-500">{{ $s->department ?: 'All staff' }}</td>
        <td class="px-4 py-2">
          @if($s->cancelled)<span class="text-[11px] px-2 py-0.5 rounded-full bg-gray-100 text-gray-500">Cancelled</span>
          @elseif($s->registered_at)<span class="text-[11px] px-2 py-0.5 rounded-full bg-green-100 text-green-700">Marked ({{ $s->attendances_count ?? $s->attendances()->count() }})</span>
          @else<span class="text-[11px] px-2 py-0.5 rounded-full bg-amber-100 text-amber-700">Not marked</span>@endif
        </td>
        <td class="px-4 py-2 text-right"><a href="{{ route('sessions.show', $s) }}" class="text-[#3C3489] font-medium hover:underline">{{ $s->registered_at ? 'Open' : 'Mark' }}</a></td>
      </tr>
      @empty
      <tr><td colspan="6" class="px-4 py-6 text-center text-gray-400">No sessions yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
