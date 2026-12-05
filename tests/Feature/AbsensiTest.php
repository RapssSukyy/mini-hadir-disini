<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AbsensiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_member_crud_and_search(): void
    {
        $this->post(route('members.store'), [
            'code' => 'A01',
            'name' => 'Anggota Contoh',
            'role' => 'Staf',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $member = Member::where('code', 'A01')->firstOrFail();
        Member::create(['code' => 'B02', 'name' => 'Anggota Lain']);

        $this->get(route('members', ['q' => 'A01']))
            ->assertOk()->assertSee('Anggota Contoh')->assertDontSee('Anggota Lain');
        $this->get(route('members', ['q' => 'Lain']))
            ->assertOk()->assertSee('Anggota Lain')->assertDontSee('Anggota Contoh');
        $this->get(route('members.edit', $member))->assertOk()->assertSee('Anggota Contoh');

        $this->post(route('members.store'), ['code' => 'A01', 'name' => 'Duplikat'])
            ->assertSessionHasErrors(['code' => 'Kode anggota sudah digunakan.']);
        $this->put(route('members.update', $member), ['code' => 'A01', 'name' => 'Nama Baru', 'role' => ''])
            ->assertRedirect(route('members'))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('members', ['code' => 'A01', 'name' => 'Nama Baru', 'role' => null]);

        $this->delete(route('members.destroy', $member))->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseMissing('members', ['id' => $member->id]);
    }

    public function test_attendance_and_export_use_the_selected_wib_date(): void
    {
        $this->travelTo(Carbon::parse('2026-12-04 18:15:00', 'UTC'));
        $member = Member::create(['code' => 'A01', 'name' => 'Contoh & Rekan']);
        $other = Member::create(['code' => 'B02', 'name' => 'Di Luar Rentang']);
        $other->attendances()->create(['attendance_date' => '2026-12-04', 'check_in' => '07:00:00']);

        $this->get(route('dashboard'))->assertOk()->assertSee('2026-12-05 (WIB)')->assertSee('Belum hadir');
        $this->post(route('checkout', $member))->assertSessionHasErrors('attendance');
        $this->post(route('checkin', $member))->assertSessionHas('success');
        $this->post(route('checkin', $member))->assertSessionHasErrors('attendance');
        $this->travel(8)->hours();
        $this->post(route('checkout', $member))->assertSessionHas('success');
        $this->post(route('checkout', $member))->assertSessionHasErrors('attendance');

        $this->assertDatabaseCount('attendances', 2);
        $this->assertDatabaseHas('attendances', [
            'member_id' => $member->id,
            'attendance_date' => '2026-12-05',
            'check_in' => '01:15:00',
            'check_out' => '09:15:00',
        ]);
        $this->get(route('dashboard'))->assertOk()->assertSee('Selesai');

        $range = ['from' => '2026-12-05', 'to' => '2026-12-05'];
        $this->get(route('report', $range))
            ->assertOk()->assertSee('Contoh & Rekan')->assertDontSee('Di Luar Rentang');
        $export = $this->get(route('export', $range))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->assertHeader('Content-Disposition', 'attachment; filename="rekap-2026-12-05-2026-12-05.xlsx"');
        $this->assertStringStartsWith("PK\x03\x04", $export->getContent());
        $this->assertStringContainsString('Contoh &amp; Rekan', $export->getContent());
        $this->assertStringNotContainsString('Di Luar Rentang', $export->getContent());

        $this->delete(route('members.destroy', $member))->assertSessionHasErrors('member');
        $this->assertDatabaseHas('members', ['id' => $member->id]);
    }

    public function test_report_validates_dates_after_resolving_defaults(): void
    {
        $this->travelTo(Carbon::parse('2026-12-05 09:00:00', 'Asia/Jakarta'));

        $this->get(route('report', ['to' => '2026-12-03']))
            ->assertOk()->assertViewHas('from', '2026-12-01')->assertViewHas('to', '2026-12-03');
        $this->get(route('report', ['from' => '2026-12-06']))
            ->assertRedirect(route('report'))->assertSessionHasErrors('to');
        $this->get(route('export', ['from' => '2026-12-05', 'to' => '2026-12-04']))
            ->assertRedirect(route('report'))->assertSessionHasErrors('to');
        $this->getJson(route('export', ['from' => '2026-02-30']))
            ->assertUnprocessable()->assertJsonValidationErrors('from');
    }
}
