<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderNote extends Model
{
    protected $fillable = ['order_id', 'note', 'audio_path'];


    protected $casts = [
        'created_at' => 'datetime:Y-m-d h:i A',
    ];

    public function Order()
    {
        return $this->belongsTo(Order::class);
    }
}
