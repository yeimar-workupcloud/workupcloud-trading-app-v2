<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('agents', fn () => Inertia::render('agents/Index'))->name('agents.index');

    Route::get('agents/{id}', fn ($id) => Inertia::render('agents/Show', [
        'agentId' => $id,
    ]))->name('agents.show');

    Route::get('agents/{id}/edit', fn ($id) => Inertia::render('agents/Edit', [
        'agentId' => $id,
    ]))->name('agents.edit');
});
