<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unduhan extends Model
{
    protected $fillable = ['materi_id', 'ip'];

    public function materi() { return $this->belongsTo(Materi::class); }
}
