<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class InventoryTransaction extends Model { protected $guarded=[]; public function item(){return $this->belongsTo(InventoryItem::class);} }
