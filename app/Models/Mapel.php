<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Mapel extends Model
{
    use HasFactory;

    protected $table = 'mapels';

    protected $fillable = [
        'nama',
        'kelas_id',
        'guru_id',
        'kode_mapel',
    ];

    protected static function booted()
    {
        static::creating(function ($mapel) {
            if (empty($mapel->kode_mapel)) {
                $mapel->kode_mapel = strtoupper(Str::random(6));
            }
        });
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }
    public function logTugas()
    {
        return $this->hasMany(LogTugas::class);
    }
}