<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'month',

        // Utility Bills
        'gas',
        'water',
        'wifi',
        'electricity',

        // Maintenance & Operations
        'maintenance',
        'furniture_repair',
        'laundry_expense',
        'service_charges',
        'housekeeping_items',

        // Staff Costs
        'salaries',
        'staff_bonus',
        'security_expense',

        // Business / Admin
        'marketing_expense',
        'taxes',

        // Others
        'other'
    ];
}
