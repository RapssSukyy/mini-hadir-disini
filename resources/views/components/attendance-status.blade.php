@props(['attendance'])
@if ($attendance?->check_out)
    <span class="status status-done"><x-icon name="check" /> Selesai</span>
@elseif ($attendance)
    <span class="status status-present"><x-icon name="in" /> Hadir</span>
@else
    <span class="status status-waiting"><x-icon name="clock" /> Belum hadir</span>
@endif
