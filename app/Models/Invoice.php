<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Invoice extends Model { protected $guarded=[]; public function customer(){return $this->belongsTo(Customer::class);} public function items(){return $this->hasMany(InvoiceItem::class);} public function payments(){return $this->hasMany(Payment::class);} public function getPaidAttribute(){return (float)$this->payments()->sum('amount');} public function getOutstandingAttribute(){return (float)$this->total_amount-$this->paid;} public function getStatusAttribute(){if($this->outstanding<=0.009)return 'paid'; return $this->paid>0?'partial':'unpaid';} }
