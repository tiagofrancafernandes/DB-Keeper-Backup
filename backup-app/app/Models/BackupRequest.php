<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BackupStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BackupRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'connections_requested',
        'actions_requested',
        'status',
        'file_path',
        'error_log',
    ];

    protected $casts = [
        'connections_requested' => 'array',
        'actions_requested' => 'array',
        'status' => BackupStatus::class,
    ];
}
