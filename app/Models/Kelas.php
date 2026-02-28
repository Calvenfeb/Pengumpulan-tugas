<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Mapel;

use Illuminate\Support\Str;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'guru_id',
        'kode_kelas',
    ];

    protected static function booted()
    {
        static::creating(function ($kelas) {
            if (empty($kelas->kode_kelas)) {
                $kelas->kode_kelas = strtoupper(Str::random(6));
            }
        });
    }

    // Kelas dimiliki 1 guru
    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    // Kelas punya banyak mapel
    public function mapels()
    {
        return $this->hasMany(Mapel::class);
    }

    // Kelas punya banyak siswa (pivot: kelas_user)
    public function siswas()
    {
        return $this->belongsToMany(User::class, 'kelas_user', 'kelas_id', 'user_id');
    }
}