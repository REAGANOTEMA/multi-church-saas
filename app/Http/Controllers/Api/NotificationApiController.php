<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class NotificationApiController extends UserApiController
{
    public function index(Request $request)
    {
        return $this->notifications($request);
    }
}
