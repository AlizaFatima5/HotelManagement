<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    // use HasFactory;
    protected $fillable = [
        'room_title',
        'image',
        'desc',
        'price',
        'wifi',
        'room_type',
        'room_category',
    ];

    // Room has many bookings
    public function bookings(){
        return $this->hasMany(Booking::class);
    }

    // Many-to-Many relationship with Amenities
    public function amenities()
    {
        return $this->belongsToMany(
            Amenities::class,    // Related model
            'amenity_room',      // Pivot table name
            'room_id',           // This model's FK in pivot
            'amenities_id'       // Related model's FK in pivot
        )->withPivot('amenity_price', 'total_price'); // optional extra columns
    }
}
