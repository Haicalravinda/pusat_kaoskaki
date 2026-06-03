<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cabang extends Model
{
    use HasFactory;

    // Explicitly define the table name as we renamed it to cabangs
    protected $table = 'cabangs';

    protected $fillable = ['number', 'status', 'address', 'latitude', 'longitude'];

    // Rename 'number' attribute helper to 'nama' for clarity in code, 
    // but map it to 'number' column since that's what exists in db,
    // or we can just use the attribute number as "Nama Cabang" in Filament.
    // Let's keep 'number' as the column to avoid database mismatches, but label it "Nama Cabang" in Filament!
    // Or we can add an accessor/mutator if needed.
    
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
