<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price_per_hour', 'description'];

    // Tambahkan attribute terhitung untuk harga per tahun (diasumsikan stored value adalah harga per hari)
    protected $appends = ['price_per_year'];

    public function getPricePerYearAttribute()
    {
        // Jika price_per_hour dipakai sebagai price per day dalam aplikasi, konversi ke annual
        $perDay = $this->price_per_hour ?? 0;
        return (float) $perDay * 365;
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
