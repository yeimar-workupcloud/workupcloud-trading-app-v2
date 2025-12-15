<?php

declare(strict_types=1);

namespace App\Domains\System\Queue\Models;

use App\Domains\Shared\Traits\AppliesFullTextSearch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class FailedJob extends Model
{
    use AppliesFullTextSearch;

    protected $table = 'failed_jobs';

    protected $fillable = [
        'uuid',
        'connection',
        'queue',
        'payload',
        'exception',
        'failed_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'failed_at' => 'datetime',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(JobBatch::class, 'uuid', 'id');
    }

    public function scopeQuickSearch($query, string $search): void
    {
        $query->where('queue', 'ILIKE', "%{$search}%")
            ->orWhere('exception', 'ILIKE', "%{$search}%")
            ->orWhere('uuid', 'ILIKE', "%{$search}%");
    }
}
