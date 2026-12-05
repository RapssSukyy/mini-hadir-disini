<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoAttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $fixtures = [
            ['Aruna', 'Operasional', 'done'],
            ['Biru', 'Layanan pelanggan', 'present'],
            ['Cakra', 'Administrasi', 'waiting'],
            ['Damar', 'Inventaris', 'done'],
            ['Emas', 'Operasional', 'present'],
            ['Fajar', 'Layanan pelanggan', 'waiting'],
            ['Gema', 'Administrasi', 'done'],
            ['Halo', 'Inventaris', 'present'],
            ['Intan', 'Operasional', 'waiting'],
            ['Jingga', 'Layanan pelanggan', 'done'],
            ['Karsa', 'Administrasi', 'present'],
            ['Lazuardi', 'Inventaris', 'waiting'],
        ];

        $now = now('Asia/Jakarta');
        $startOfDay = $now->copy()->startOfDay();

        DB::transaction(function () use ($fixtures, $now, $startOfDay) {
            foreach ($fixtures as $index => [$alias, $role, $status]) {
                $name = 'Demo '.$alias;
                $member = Member::firstOrCreate(
                    ['code' => sprintf('DEMO-HDS-%02d', $index + 1)],
                    ['name' => $name, 'role' => $role],
                );

                if ($member->name !== $name || $member->role !== $role || $status === 'waiting') {
                    continue;
                }

                $checkIn = $now->copy()->subMinutes(180 + $index * 7)->max($startOfDay);
                $checkOut = $status === 'done'
                    ? $now->copy()->subMinutes(18 + $index * 3)->max($startOfDay)->format('H:i:s')
                    : null;

                $member->attendances()->firstOrCreate(
                    ['attendance_date' => $now->toDateString()],
                    ['check_in' => $checkIn->format('H:i:s'), 'check_out' => $checkOut],
                );
            }
        });
    }
}
