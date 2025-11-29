<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Customer extends Model
{
    use HasFactory, LogsActivity;

    // Allow mass assignment
    protected $fillable = [
        'name',
        'phone',
        'village',
        'note',
        'is_active',
    ];

    // Spatie Activity log options
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('customer')
            ->logAll() // log all attributes
            ->logOnlyDirty() // log only changed attributes
            ->setDescriptionForEvent(fn(string $eventName) => "Customer has been {$eventName}");
    }
}
