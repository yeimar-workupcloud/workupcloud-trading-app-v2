<?php

declare(strict_types=1);

use App\Domains\Copilot\Http\Controllers\CopilotAgentController;
use App\Domains\Copilot\Http\Controllers\CopilotCapabilityController;
use App\Domains\Copilot\Http\Controllers\CopilotCommandController;
use App\Domains\Copilot\Http\Controllers\CopilotConversationController;
use App\Domains\Copilot\Http\Controllers\CopilotMessageController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'copilot'], function () {
    // =========================================================================
    // Conversations Management
    // =========================================================================
    Route::get('conversations', [CopilotConversationController::class, 'index'])
        ->name('copilot.conversations.index');
    Route::get('conversations/{id}', [CopilotConversationController::class, 'show'])
        ->name('copilot.conversations.show');
    Route::delete('conversations/{id}', [CopilotConversationController::class, 'destroy'])
        ->name('copilot.conversations.destroy');

    // =========================================================================
    // Messages (Chat)
    // =========================================================================
    Route::post('messages', CopilotMessageController::class)
        ->name('copilot.messages.store');

    // =========================================================================
    // Commands (Structured Actions)
    // =========================================================================
    Route::post('commands', CopilotCommandController::class)
        ->name('copilot.commands.execute');

    // =========================================================================
    // Capabilities (Feature Discovery)
    // =========================================================================
    Route::get('capabilities', CopilotCapabilityController::class)
        ->name('copilot.capabilities');

    // =========================================================================
    // Trading Agents (AI Agents)
    // =========================================================================
    Route::prefix('agents')->group(function () {
        // CRUD Operations
        Route::get('/', [CopilotAgentController::class, 'index'])
            ->name('copilot.agents.index');
        Route::post('/', [CopilotAgentController::class, 'store'])
            ->name('copilot.agents.store');
        Route::get('{id}', [CopilotAgentController::class, 'show'])
            ->name('copilot.agents.show');
        Route::put('{id}', [CopilotAgentController::class, 'update'])
            ->name('copilot.agents.update');
        Route::patch('{id}', [CopilotAgentController::class, 'update'])
            ->name('copilot.agents.patch');
        Route::delete('{id}', [CopilotAgentController::class, 'destroy'])
            ->name('copilot.agents.destroy');

        // Agent Actions
        Route::post('{id}/toggle', [CopilotAgentController::class, 'toggle'])
            ->name('copilot.agents.toggle');
        Route::post('{id}/execute', [CopilotAgentController::class, 'execute'])
            ->name('copilot.agents.execute');
        Route::get('{id}/logs', [CopilotAgentController::class, 'logs'])
            ->name('copilot.agents.logs');
    });
});
