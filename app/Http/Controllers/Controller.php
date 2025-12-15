<?php

namespace App\Http\Controllers;

use App\Domains\Shared\Traits\FormatsApiResponses;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class Controller
{
    use AuthorizesRequests;
    use FormatsApiResponses;
}
