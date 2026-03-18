<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    //
    //gerando o id pra quand não for passado
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($reservation) {
            if(empty($reservation->id)){
                $reservation->id = random_int(1, 1000000000); 
            }
        });
    }
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'room_id',
        'room_reservation_id',
        'customer_first_name',
        'customer_last_name',
        'arrival_date',
        'departure_date',
        'currency_code',
        'meal_plan',
        'guest_count',
        'total_price',
        'reservation_date'
    ];

    public function room() {
        return $this->belongsTo(Room::class);
    }



}
