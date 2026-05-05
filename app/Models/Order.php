<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Events\OrderUpdated;
use App\Models\Driver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'title',
        'pickup_date',
        'dropoff_date',
        'pickup_address',
        'pickup_latitude',
        'pickup_longitude',
        'dropoff_address',
        'dropoff_latitude',
        'dropoff_longitude',
        'current_location_address',
        'current_location_latitude',
        'current_location_longitude',
        'last_location_update',
    ];

    protected $casts = [
        'pickup_date' => 'datetime:Y-m-d h:i A',
        'dropoff_date' => 'datetime:Y-m-d h:i A',
        'last_location_update' => 'datetime:Y-m-d h:i A',
        'status' => OrderStatus::class,
    ];


    public static function GetStatusText(OrderStatus $orderStatus)
    {
        return match ($orderStatus) {
            OrderStatus::New => 'طلبية جديدة',
            OrderStatus::Picked => 'تم الشحن',
            OrderStatus::Paused => 'متوقفة مؤقتا',
            OrderStatus::Moving => 'جار النقل',
            OrderStatus::Dropped => 'تم التسليم'
        };
    }

    public static function GetStatusOptions()
    {
        $options = [];
        foreach (OrderStatus::cases() as $case) {
            $options[$case->value] = static::GetStatusText($case);
        }
        return $options;
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
    public function notes()
    {
        return $this->hasMany(OrderNote::class)->orderBy('created_at','desc');
    }
}
