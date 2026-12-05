<?php
namespace App\Http\Controllers;
use App\Models\Attendance;
use App\Models\Member;
use App\Support\Xlsx;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
class AbsensiController extends Controller {
    private function clock(){ return now('Asia/Jakarta'); }
    public function index(){
        $date=$this->clock()->toDateString();
        $members=Member::with(['attendances'=>fn($q)=>$q->where('attendance_date',$date)])->orderBy('name')->get();
        $present=Attendance::where('attendance_date',$date)->count();
        $out=Attendance::where('attendance_date',$date)->whereNotNull('check_out')->count();
        return view('dashboard',compact('members','present','out','date'));
    }
    public function members(Request $r){
        $search=trim((string)$r->query('q',''));
        $members=Member::when($search!== '',fn($q)=>$q->where(fn($q)=>$q->where('name','like','%'.$search.'%')->orWhere('code','like','%'.$search.'%')))->orderBy('name')->get();
        return view('members',compact('members','search'));
    }
    private function data(Request $r,?Member $member=null):array{
        return $r->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('members', 'code')->ignore($member?->id)],
            'name' => ['required', 'string', 'max:100'],
            'role' => ['nullable', 'string', 'max:100'],
        ], [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'max.string' => ':Attribute maksimal :max karakter.',
            'code.unique' => 'Kode anggota sudah digunakan.',
        ], [
            'code' => 'kode anggota',
            'name' => 'nama lengkap',
            'role' => 'jabatan',
        ]);
    }
    public function store(Request $r){Member::create($this->data($r));return back()->with('success','Anggota berhasil ditambahkan.');}
    public function edit(Member $member){return view('edit',compact('member'));}
    public function update(Request $r,Member $member){$member->update($this->data($r,$member));return redirect()->route('members')->with('success','Anggota berhasil diperbarui.');}
    public function destroy(Member $member){
        $deleted = DB::transaction(function () use ($member) {
            $lockedMember = Member::whereKey($member->id)->lockForUpdate()->firstOrFail();

            if ($lockedMember->attendances()->exists()) {
                return false;
            }

            return $lockedMember->delete();
        });

        return $deleted
            ? back()->with('success', 'Anggota dihapus.')
            : back()->withErrors(['member' => 'Anggota memiliki riwayat absensi dan tidak dapat dihapus.']);
    }
    public function checkIn(Member $member){
        $now=$this->clock();
        $created=DB::transaction(function()use($member,$now){
            Member::whereKey($member->id)->lockForUpdate()->firstOrFail();
            if(Attendance::where('member_id',$member->id)->where('attendance_date',$now->toDateString())->exists())return false;
            Attendance::create(['member_id'=>$member->id,'attendance_date'=>$now->toDateString(),'check_in'=>$now->format('H:i:s')]);return true;
        });
        return $created?back()->with('success','Check-in berhasil.'):back()->withErrors(['attendance'=>'Anggota sudah check-in hari ini.']);
    }
    public function checkOut(Member $member){
        $now=$this->clock();
        $updated=Attendance::where('member_id',$member->id)->where('attendance_date',$now->toDateString())->whereNull('check_out')->update(['check_out'=>$now->format('H:i:s')]);
        return $updated?back()->with('success','Check-out berhasil.'):back()->withErrors(['attendance'=>'Check-in belum dilakukan atau check-out sudah tercatat.']);
    }
    private function reportData(Request $r):array{
        $filters = $r->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ], [
            'from.date_format' => 'Tanggal mulai harus berupa tanggal yang valid.',
            'to.date_format' => 'Tanggal akhir harus berupa tanggal yang valid.',
        ]);
        $today = $this->clock();
        $from = $filters['from'] ?? $today->copy()->startOfMonth()->toDateString();
        $to = $filters['to'] ?? $today->toDateString();

        if ($to < $from) {
            throw ValidationException::withMessages([
                'to' => 'Sampai tanggal harus sama dengan atau setelah dari tanggal.',
            ])->redirectTo(route('report'));
        }
        $records=Attendance::with('member')->whereBetween('attendance_date',[$from,$to])->orderByDesc('attendance_date')->orderBy('check_in')->get();
        return compact('records','from','to');
    }
    public function report(Request $r){return view('report',$this->reportData($r));}
    public function export(Request $r){
        $data=$this->reportData($r);$rows=[['Kode','Nama','Jabatan','Tanggal','Check-in','Check-out','Status']];
        foreach($data['records'] as $a)$rows[]=[$a->member->code,$a->member->name,$a->member->role,$a->attendance_date,$a->check_in,$a->check_out??'', $a->check_out?'Selesai':'Hadir'];
        return response(Xlsx::build($rows),200,['Content-Type'=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet','Content-Disposition'=>'attachment; filename="rekap-'.$data['from'].'-'.$data['to'].'.xlsx"']);
    }
}
