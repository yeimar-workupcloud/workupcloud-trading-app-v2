<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class AgentConfiguration extends Model
{
    use HasFactory;

    protected $table = 'copilot_agent_configurations';

    protected $fillable = [
        'agent_id',
        'key',
        'value',
    ];
}
