<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdraw extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'total_komisi',
        'jumlah_withdraw',
        'reference_no',
        'response_payload',
        'is_simulated',
        'sisa_komisi',
        'status',
        'bank_name',
        'nomor_rekening',
        'atas_nama',
        'keterangan',
        'processed_at',
        'processed_by',
    ];

    protected $casts = [
        'total_komisi'     => 'decimal:2',
        'jumlah_withdraw'  => 'decimal:2',
        'sisa_komisi'      => 'decimal:2',
        'response_payload' => 'array',
        'is_simulated'     => 'boolean',
        'processed_at'     => 'datetime',
    ];

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
