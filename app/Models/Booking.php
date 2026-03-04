<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    //
    protected $fillable=[
        'room_id',
        'name',
        'email',
        'phone',
        'startdate',
        'enddate',
        'status',
    ];
    // public function room(){
    //   return  $this->hasOne('App\Models\Room','id','room_id');
    // }

    public function room(){
    return $this->belongsTo('App\Models\Room');
}
public function user(){
        return $this->belongsTo('App\Models\User');
    }
}
