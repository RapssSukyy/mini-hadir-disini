@extends('layout')
@section('title', 'Rekap')
@section('content')
    <header class="page-heading">
        <span class="icon-tile"><x-icon name="report" /></span>
        <h1>Rekap kehadiran</h1>
        <p>Lihat riwayat absensi dan unduh data untuk periode yang dipilih.</p>
    </header>

    <section class="glass panel report-filter" aria-labelledby="filter-title">
        <div class="panel-header">
            <h2 id="filter-title">Periode laporan</h2>
            <a class="button button-secondary" href="{{ route('export', ['from' => $from, 'to' => $to]) }}"><x-icon name="download" /> Unduh Excel (.xlsx)</a>
        </div>
        <form class="filter-form" method="GET" action="{{ route('report') }}">
            <label for="from">Dari tanggal
                <input type="date" id="from" name="from" value="{{ $from }}" required>
            </label>
            <label for="to">Sampai tanggal
                <input type="date" id="to" name="to" value="{{ $to }}" required>
            </label>
            <button class="button button-primary" data-pending="Memfilter…"><x-icon name="filter" /> Filter</button>
        </form>
    </section>

    <section class="glass panel" aria-labelledby="report-results">
        <div class="panel-header">
            <div>
                <h2 id="report-results">Catatan kehadiran</h2>
                <p>{{ $records->count() }} catatan dalam periode ini</p>
            </div>
        </div>
        @if ($records->isEmpty())
            <x-empty-state icon="calendar" heading="Belum ada catatan">Pilih rentang tanggal lain untuk melihat riwayat absensi.</x-empty-state>
        @else
            <table class="data-table report-table" role="table" aria-labelledby="report-results">
                <thead role="rowgroup">
                    <tr role="row"><th scope="col">Anggota</th><th scope="col">Tanggal</th><th scope="col">Masuk</th><th scope="col">Pulang</th><th scope="col">Status</th></tr>
                </thead>
                <tbody role="rowgroup">
                    @foreach ($records as $attendance)
                        <tr role="row">
                            <td role="cell" class="member-cell"><x-member-identity :member="$attendance->member" /></td>
                            <td role="cell" class="date-cell"><span class="mobile-label" aria-hidden="true">Tanggal</span><time datetime="{{ $attendance->attendance_date }}">{{ \Illuminate\Support\Carbon::parse($attendance->attendance_date)->locale('id')->translatedFormat('j M Y') }}</time></td>
                            <td role="cell" class="time-cell"><span class="mobile-label" aria-hidden="true">Masuk</span>{{ $attendance->check_in }}</td>
                            <td role="cell" class="time-cell"><span class="mobile-label" aria-hidden="true">Pulang</span>{{ $attendance->check_out ?? '–' }}</td>
                            <td role="cell" class="status-cell"><x-attendance-status :attendance="$attendance" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>
@endsection
