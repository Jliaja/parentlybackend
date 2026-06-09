<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Forum extends Model
{
    protected $table = 'forum';

    protected $fillable = ['user_id', 'dokter_id', 'pertanyaan', 'jawaban'];

    public function ortu(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dokter_id');
    }
}