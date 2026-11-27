<?php

namespace App\Models;

use Database\Factories\ComplaintHistoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplaintHistory extends Model
{
    /** @use HasFactory<ComplaintHistoryFactory> */
    use HasFactory;

    protected $fillable = [
        'complaint_id',
        'actor_id',
        'status',
        'judul',
        'keterangan',
        'lampiran_path',
        'lampiran_nama',
        'lampiran_info',
    ];

    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
