<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class MeApiController extends UserApiController
{
    public function index(Request $request)
    {
        return $this->me($request);
    }
}
