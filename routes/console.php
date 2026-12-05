<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:create', function () {
    $validator = Validator::make([
        'name' => trim((string) $this->ask('Nama admin')),
        'email' => Str::lower(trim((string) $this->ask('Email admin'))),
        'password' => $this->secret('Kata sandi (minimal 12 karakter)'),
        'password_confirmation' => $this->secret('Ulangi kata sandi'),
    ], [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:12', 'confirmed'],
    ], [
        'name.required' => 'Nama admin wajib diisi.',
        'name.max' => 'Nama admin terlalu panjang.',
        'email.required' => 'Email admin wajib diisi.',
        'email.email' => 'Masukkan alamat email yang valid.',
        'email.max' => 'Alamat email terlalu panjang.',
        'email.unique' => 'Email ini sudah terdaftar.',
        'password.required' => 'Kata sandi wajib diisi.',
        'password.min' => 'Kata sandi harus memiliki minimal 12 karakter.',
        'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
    ]);

    $password = $validator->getData()['password'];
    $validator->after(function ($validator) use ($password) {
        if (is_string($password) && strlen($password) > 72) {
            $validator->errors()->add('password', 'Kata sandi terlalu panjang (maksimal 72 byte).');
        }
    });

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }

    User::create($validator->validated());
    $this->info('Akun admin berhasil dibuat.');

    return 0;
})->purpose('Membuat akun admin Mini Hadir diSini');
