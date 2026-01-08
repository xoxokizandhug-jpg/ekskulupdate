<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ekskul extends Model
{
    protected $table = 'ekskul';
    protected $primaryKey = 'id_ekskul';
    public $timestamps = false;

    protected $fillable = ['id_guru','nama_ekskul','jam_mulai','jam_selesai'];

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id_guru');
    }
}
