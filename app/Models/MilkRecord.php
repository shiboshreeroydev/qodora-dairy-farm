<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MilkRecord extends Model { protected $guarded=[]; public function animal(){return $this->belongsTo(Animal::class);} public function getStatusAttribute(){$s=\App\Support\Dairy::setting('sessions_per_day',3); $filled=collect([$this->session1,$this->session2,$this->session3])->take($s)->filter(fn($v)=>$v!==null)->count(); return $filled>=$s?'complete':'incomplete';} }
