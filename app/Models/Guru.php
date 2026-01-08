<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';
    protected $primaryKey = 'id_guru';
    public $timestamps = false;

    protected $fillable = ['id_user','nik']; // ikutin SQL kamu (kalau ada kolom lain, tambahin)

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
