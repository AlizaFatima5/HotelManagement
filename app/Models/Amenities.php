<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Amenities extends Model
{
    protected $fillable = [
        'name',
        'category',
        'price',
    ];

    // Many-to-Many relationship with Rooms
    public function rooms()
    {
        return $this->belongsToMany(
            Room::class,        // Related model
            'amenity_room',     // Pivot table name
            'amenities_id',     // This model's FK in pivot
            'room_id'           // Related model's FK in pivot
        )->withPivot('amenity_price', 'total_price'); // optional extra columns
    }
}
