<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    protected $fillable = [
        'user_id',
        'basic_salary',
        'allowances',
        'deductions',
        'net_salary',
        'month',
        'year',
        'status',
        'payment_date',
        'notes',
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2',
        'allowances' => 'decimal:2',
        'deductions' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'payment_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($salary) {
            $salary->net_salary = $salary->basic_salary + $salary->allowances - $salary->deductions;
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
