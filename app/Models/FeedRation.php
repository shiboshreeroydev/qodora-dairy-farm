<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class FeedRation extends Model { protected $guarded=[]; public function animal(){return $this->belongsTo(Animal::class);} public function feedItem(){return $this->belongsTo(FeedItem::class);} }
