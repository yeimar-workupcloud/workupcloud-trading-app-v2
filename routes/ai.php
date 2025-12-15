<?php

declare(strict_types=1);

use App\Mcp\Servers\TypeeServer;
use Laravel\Mcp\Facades\Mcp;

// Register the Trading Server
Mcp::web('/mcp', TypeeServer::class)
    ->middleware(['auth:sanctum']); // Assuming sanctum auth for now as per docs advice
