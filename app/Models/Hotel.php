<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    //
      //gerando o id pra quand não for passado
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($hotel) {
            if(empty($hotel->id)){
                $hotel->id = random_int(1, 1000000000); 
            }
        });
    }

    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'name',
    ];

    public function rooms(){
        return $this->hasMany(Room::class);
    }
    
}
