<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Attendance extends Model {
    protected $fillable = ['member_id','attendance_date','check_in','check_out'];
    public function member(): BelongsTo { return $this->belongsTo(Member::class); }
}
