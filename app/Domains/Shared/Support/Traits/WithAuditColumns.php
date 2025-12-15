<?php

declare(strict_types=1);

namespace App\Domains\Shared\Support\Traits;

use Illuminate\Database\Schema\Blueprint;

trait WithAuditColumns
{
    /**
     * Add audit fields (created_by and updated_by) to a table.
     */
    protected function addAuditFields(Blueprint $blueprint): void
    {
        $blueprint->foreignId('created_by')->nullable()->constrained('users')->onDelete('cascade');
        $blueprint->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
    }

    /**
     * Add audit fields with custom table name for users.
     */
    protected function addAuditFieldsWithCustomUsersTable(Blueprint $blueprint, string $usersTable): void
    {
        $blueprint->foreignId('created_by')->constrained($usersTable)->onDelete('cascade');
        $blueprint->foreignId('updated_by')->nullable()->constrained($usersTable)->onDelete('set null');
    }
}
