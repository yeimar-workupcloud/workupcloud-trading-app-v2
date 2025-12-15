<?php

declare(strict_types=1);

namespace App\Domains\System\Queue\Models;

use App\Domains\Shared\Traits\AppliesFullTextSearch;
use App\Events\JobProgressUpdated;
use Database\Factories\JobProgressFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class JobProgress extends Model
{
    use AppliesFullTextSearch, HasFactory, HasUuids;

    protected $fillable = [
        'batch_id',
        'type',
        'progress',
        'status',
        'metadata',
        'error_message',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'progress' => 'integer',
        'metadata' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(JobBatch::class, 'batch_id', 'id');
    }

    public function scopeQuickSearch($query, string $search): void
    {
        $query->where('type', 'ILIKE', "%{$search}%")
            ->orWhere('status', 'ILIKE', "%{$search}%");
    }

    protected static function boot(): void
    {
        parent::boot();

        self::updated(function (JobProgress $jobProgress) {
            if ($jobProgress->wasChanged(['status', 'progress', 'metadata', 'error_message', 'completed_at'])) {
                event(new JobProgressUpdated($jobProgress));
            }
        });

        self::created(function (JobProgress $jobProgress) {
            event(new JobProgressUpdated($jobProgress));
        });
    }

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): Factory
    {
        return JobProgressFactory::new();
    }

    #[Scope]
    protected function active($query)
    {
        return $query->whereIn('status', ['running', 'pending']);
    }

    #[Scope]
    protected function completed($query)
    {
        return $query->where('status', 'completed');
    }

    #[Scope]
    protected function failed($query)
    {
        return $query->where('status', 'failed');
    }
}
