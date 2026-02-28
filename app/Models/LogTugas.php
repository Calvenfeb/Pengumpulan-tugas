<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogTugas extends Model
{
    protected $table = 'log_tugas';

    protected $fillable = [
        'nama_siswa',
        'judul_tugas',
        'link_tugas',
        'file_tugas',
        'file_jawaban',
        'link_jawaban',
        'status',
        'role',
        'mapel_id',
        'user_id',
    ];

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    public function siswa()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
