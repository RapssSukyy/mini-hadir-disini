@extends('layout')
@section('title', 'Anggota')
@section('content')
    <header class="page-heading">
        <span class="icon-tile"><x-icon name="users" /></span>
        <h1>Daftar anggota</h1>
        <p>Tambah anggota dan perbarui data untuk absensi.</p>
    </header>

    <div class="members-layout">
        <section class="glass panel member-add" aria-labelledby="add-member">
            <div class="panel-header">
                <h2 id="add-member">Tambah anggota</h2>
            </div>
            <form class="stack-form" method="POST" action="{{ route('members.store') }}">
                @csrf
                <x-member-fields />
                <button class="button button-primary" data-pending="Menyimpan…"><x-icon name="plus" /> Tambah anggota</button>
            </form>
        </section>

        <section class="glass panel" aria-labelledby="member-directory">
            <div class="panel-header">
                <div>
                    <h2 id="member-directory">Data anggota</h2>
                    <p>{{ $members->count() }} anggota{{ $search !== '' ? ' ditemukan' : ' terdaftar' }}</p>
                </div>
            </div>
            <form class="search-form" method="GET" action="{{ route('members') }}">
                <label class="search-field">
                    <span class="sr-only">Cari nama atau kode anggota</span>
                    <x-icon name="search" />
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau kode">
                </label>
                <button class="button button-secondary" data-pending="Mencari…">Cari</button>
                @if ($search !== '')
                    <a class="button button-quiet" href="{{ route('members') }}">Reset</a>
                @endif
            </form>
            @if ($members->isEmpty())
                <x-empty-state icon="users" :heading="$search !== '' ? 'Anggota tidak ditemukan' : 'Belum ada anggota'">
                    {{ $search !== '' ? 'Coba kata kunci lain atau reset pencarian.' : 'Anggota yang ditambahkan akan tampil di sini.' }}
                </x-empty-state>
            @else
                <noscript><p class="noscript-note">Aktifkan JavaScript untuk membuka konfirmasi penghapusan.</p></noscript>
                <table class="data-table members-table" role="table" aria-labelledby="member-directory">
                    <thead role="rowgroup">
                        <tr role="row"><th scope="col">Anggota</th><th scope="col">Jabatan</th><th scope="col">Aksi</th></tr>
                    </thead>
                    <tbody role="rowgroup">
                        @foreach ($members as $member)
                            <tr role="row">
                                <td role="cell" class="member-cell"><x-member-identity :member="$member" /></td>
                                <td role="cell" class="role-cell"><span class="mobile-label" aria-hidden="true">Jabatan</span>{{ $member->role ?: '–' }}</td>
                                <td role="cell" class="action-cell">
                                    <div class="row-actions">
                                        <a class="button button-secondary" href="{{ route('members.edit', $member) }}" aria-label="Edit {{ $member->name }}"><x-icon name="edit" /> Edit</a>
                                        <form id="delete-member-{{ $member->id }}" method="POST" action="{{ route('members.destroy', $member) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button button-danger" type="button" data-confirm-member="{{ $member->name }}" aria-label="Hapus {{ $member->name }}" hidden><x-icon name="trash" /> Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <dialog id="member-confirm" class="glass confirm-dialog" aria-labelledby="confirm-title" aria-describedby="confirm-message">
                    <span class="icon-tile tone-danger"><x-icon name="trash" /></span>
                    <h2 id="confirm-title">Hapus anggota?</h2>
                    <p id="confirm-message"><strong data-confirm-name></strong> akan dihapus dari daftar anggota.</p>
                    <div class="dialog-actions">
                        <form method="dialog"><button class="button button-secondary" autofocus>Batal</button></form>
                        <button id="confirm-delete" class="button button-danger-solid" type="submit" data-pending="Menghapus…">Hapus anggota</button>
                    </div>
                </dialog>
            @endif
        </section>
    </div>
@endsection
