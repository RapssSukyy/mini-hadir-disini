@extends('layout')
@section('title', 'Edit anggota')
@section('content')
    <a class="button back-link" href="{{ route('members') }}"><x-icon name="back" /> Kembali ke anggota</a>
    <header class="page-heading">
        <span class="icon-tile"><x-icon name="edit" /></span>
        <h1>Edit anggota</h1>
        <p>Perbarui informasi untuk {{ $member->name }}.</p>
    </header>
    <section class="glass panel edit-panel" aria-label="Form edit anggota">
        <form class="stack-form" method="POST" action="{{ route('members.update', $member) }}">
            @csrf
            @method('PUT')
            <x-member-fields :member="$member" />
            <div class="form-actions">
                <button class="button button-primary" data-pending="Menyimpan…"><x-icon name="check" /> Simpan perubahan</button>
                <a class="button button-secondary" href="{{ route('members') }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
