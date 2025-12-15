<?php

declare(strict_types=1);

namespace App\Domains\System\Queue\Models;

use App\Domains\Shared\Traits\AppliesFullTextSearch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class JobBatch extends Model
{
    use AppliesFullTextSearch;

    public $incrementing = false;

    protected $table = 'job_batches';

    protected $fillable = [
        'id',
        'name',
        'total_jobs',
        'pending_jobs',
        'failed_jobs',
        'failed_job_ids',
        'options',
        'cancelled_at',
        'created_at',
        'finished_at',
    ];

    protected $casts = [
        'failed_job_ids' => 'array',
        'options' => 'array',
        'cancelled_at' => 'datetime',
        'created_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    protected $keyType = 'string';

    public function failedJobs(): HasMany
    {
        return $this->hasMany(FailedJob::class, 'uuid', 'id');
    }

    public function progress(): HasMany
    {
        return $this->hasMany(JobProgress::class, 'batch_id', 'id');
    }

    public function scopeQuickSearch($query, string $search): void
    {
        $query->where('name', 'ILIKE', "%{$search}%")
            ->orWhere('id', 'ILIKE', "%{$search}%");
    }

    public function getProgressPercentageAttribute(): float
    {
        if ($this->total_jobs === 0) {
            return 0;
        }

        $completed = $this->total_jobs - $this->pending_jobs;

        return round(($completed / $this->total_jobs) * 100, 2);
    }

    public function getStatusAttribute(): string
    {
        if ($this->cancelled_at) {
            return 'cancelled';
        }

        if ($this->finished_at) {
            return $this->failed_jobs > 0 ? 'completed_with_failures' : 'completed';
        }

        if ($this->failed_jobs > 0) {
            return 'running_with_failures';
        }

        return 'running';
    }

    public function finished(): bool
    {
        return $this->finished_at !== null;
    }

    public function cancelled(): bool
    {
        return $this->cancelled_at !== null;
    }
}
