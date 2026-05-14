<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BackupStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property array|null $connections_requested
 * @property array|null $actions_requested
 * @property BackupStatus $status
 * @property string|null $file_path
 * @property string|null $error_log
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|BackupRequest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BackupRequest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BackupRequest query()
 * @method static \Illuminate\Database\Eloquent\Builder|BackupRequest whereActionsRequested($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BackupRequest whereConnectionsRequested($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BackupRequest whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BackupRequest whereErrorLog($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BackupRequest whereFilePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BackupRequest whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BackupRequest whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BackupRequest whereUpdatedAt($value)
 * @mixin \Eloquent
 */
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
