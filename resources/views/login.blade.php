@extends('layout')
@section('title', 'Masuk admin')
@section('body-class', 'guest')
@section('main-class', 'login-frame')
@section('content')
    <section class="login-story" aria-label="Mini Hadir diSini">
        <div class="brand brand-on-dark">
            <img src="{{ asset('images/hadir-mark.svg') }}" width="48" height="48" alt="">
            <span>Mini Hadir <strong>diSini</strong></span>
        </div>
        <x-orb />
        <div class="login-story-copy">
            <p class="login-statement">Kehadiran tercatat.<br>Rekap siap diunduh.</p>
            <p>Kelola absensi dan data anggota dari satu tempat.</p>
        </div>
    </section>
    <section class="login-card" aria-labelledby="login-title">
        <span class="icon-tile"><x-icon name="in" /></span>
        <h1 id="login-title">Masuk admin</h1>
        <p>Gunakan akun admin untuk mengakses absensi.</p>
        @include('partials.feedback')
        <form class="stack-form" method="POST" action="{{ route('login.store') }}">
            @csrf
            <label for="email">Alamat email
                <input type="email" id="email" name="email" autocomplete="username" value="{{ old('email') }}" placeholder="nama@contoh.id" required @error('email') aria-invalid="true" @enderror>
            </label>
            <label for="password">Kata sandi
                <input type="password" id="password" name="password" autocomplete="current-password" required @error('password') aria-invalid="true" @enderror>
            </label>
            <button class="button button-primary" type="submit" data-pending="Sedang masuk…">
                Masuk <x-icon name="arrow" />
            </button>
        </form>
    </section>
@endsection
