<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;
    protected $table = 'equipment'; // Specify the table name if it doesn't follow Laravel's naming convention

    protected $fillable = [
        'equipment_name',     // Name of the equipment
        'category',
        'description',
        'maintenance_date',
        'daily_rental_rate',
        'status',            // Status
    ];

    // Add relationships here if needed in the future
}
