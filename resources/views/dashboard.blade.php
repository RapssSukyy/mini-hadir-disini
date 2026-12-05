@extends('layout')
@section('title', 'Absensi')
@section('content')
    <section class="attendance-hero" aria-labelledby="attendance-title">
        <div class="hero-copy">
            <div class="hero-date">
                <x-icon name="calendar" />
                <time datetime="{{ $date }}" title="{{ $date }} (WIB)">
                    {{ \Illuminate\Support\Carbon::parse($date, 'Asia/Jakarta')->locale('id')->translatedFormat('l, j F Y') }} <span>· WIB</span>
                </time>
            </div>
            <h1 id="attendance-title">Absensi hari ini</h1>
            <p>Catat jam masuk dan pulang anggota dalam satu daftar.</p>
        </div>
        <x-orb />
    </section>

    <dl class="summary" aria-label="Ringkasan kehadiran hari ini">
        @foreach ([
            ['Total anggota', $members->count(), 'users', 'blue'],
            ['Sudah check-in', $present, 'in', 'violet'],
            ['Sudah check-out', $out, 'check', 'green'],
            ['Belum check-in', $members->count() - $present, 'clock', 'neutral'],
        ] as [$label, $value, $icon, $tone])
            <div class="metric glass">
                <span class="icon-tile tone-{{ $tone }}"><x-icon :name="$icon" /></span>
                <dt>{{ $label }}</dt>
                <dd>{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    <section class="glass panel" aria-labelledby="attendance-list">
        <div class="panel-header">
            <div>
                <h2 id="attendance-list">Daftar absensi</h2>
                <p>Jam masuk dan pulang ditampilkan dalam WIB.</p>
            </div>
            <a class="button button-secondary" href="{{ route('members') }}"><x-icon name="users" /> Kelola anggota</a>
        </div>
        @if ($members->isEmpty())
            <x-empty-state icon="users" heading="Belum ada anggota">Tambahkan anggota untuk mulai mencatat kehadiran.</x-empty-state>
        @else
            <table class="data-table attendance-table" role="table" aria-labelledby="attendance-list">
                <thead role="rowgroup">
                    <tr role="row"><th scope="col">Anggota</th><th scope="col">Masuk</th><th scope="col">Pulang</th><th scope="col">Status</th><th scope="col">Aksi</th></tr>
                </thead>
                <tbody role="rowgroup">
                    @foreach ($members as $member)
                        @php($attendance = $member->attendances->first())
                        <tr role="row">
                            <td role="cell" class="member-cell"><x-member-identity :member="$member" /></td>
                            <td role="cell" class="time-cell"><span class="mobile-label" aria-hidden="true">Masuk</span>{{ $attendance?->check_in ?? '–' }}</td>
                            <td role="cell" class="time-cell"><span class="mobile-label" aria-hidden="true">Pulang</span>{{ $attendance?->check_out ?? '–' }}</td>
                            <td role="cell" class="status-cell"><x-attendance-status :attendance="$attendance" /></td>
                            <td role="cell" class="action-cell">
                                @if (! $attendance)
                                    <form method="POST" action="{{ route('checkin', $member) }}">
                                        @csrf
                                        <button class="button button-primary" data-pending="Mencatat…"><x-icon name="in" /> Check-in</button>
                                    </form>
                                @elseif (! $attendance->check_out)
                                    <form method="POST" action="{{ route('checkout', $member) }}">
                                        @csrf
                                        <button class="button button-secondary" data-pending="Mencatat…"><x-icon name="logout" /> Check-out</button>
                                    </form>
                                @else
                                    <span class="muted-text">Tercatat</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>
@endsection
