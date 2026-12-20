<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Animal extends Model { protected $guarded=[]; public function milkRecords(){return $this->hasMany(MilkRecord::class);} public function getAgeAttribute(){return $this->dob? \Carbon\Carbon::parse($this->dob)->age.' yrs':null;} }
