<?php

namespace App\Http\Controllers\Api;

use App\Models\Church;
use Illuminate\Http\Request;

class EventApiController extends ChurchApiController
{
    public function index(Request $request, Church|string|null $church = null)
    {
        return $this->events($request, $church);
    }
}
