<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
       //
        //gerando o id pra quand não for passado
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($room) {
            if(empty($room->id)){
                $room->id = random_int(1, 1000000000); 
            }
        });
    }
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'hotel_id',
        'name',
        'inventory_count',
    ];

    public function hotel(){
        return $this->belongsTo(Hotel::class);
    }

    public function reservations(){
        return $this->hasMany(Reservation::class);
    }
}
