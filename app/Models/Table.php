<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_number',
        'status',
        'capacity',
        'is_window_seat',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function activeOrder()
    {
        // An active order is an order associated with the table that is not yet completed/archived.
        // The existing status are: 'menunggu', 'diproses', 'selesai', 'diarsipkan'.
        // Let's consider 'diarsipkan' as the fully completed/closed state.
        return $this->hasOne(Order::class)->where('status', '!=', 'diarsipkan')->latest();
    }
}
