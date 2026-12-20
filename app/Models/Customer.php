<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Customer extends Model { protected $guarded=[]; public function sales(){return $this->hasMany(MilkSale::class);} public function invoices(){return $this->hasMany(Invoice::class);} public function payments(){return $this->hasMany(Payment::class);} public function getBalanceAttribute(){return (float)$this->sales()->sum('amount')-(float)$this->payments()->sum('amount');} }
