<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class FeedTransaction extends Model { protected $guarded=[]; public function feedItem(){return $this->belongsTo(FeedItem::class);} }
