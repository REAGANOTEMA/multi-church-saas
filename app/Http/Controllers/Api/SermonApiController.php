<?php

namespace App\Http\Controllers\Api;

use App\Models\Church;
use Illuminate\Http\Request;

class SermonApiController extends ChurchApiController
{
    public function index(Request $request, Church|string|null $church = null)
    {
        return $this->sermons($request, $church);
    }
}
