<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

class RegisterController extends Controller
{
    /**
     * Public user registration is permanently disabled.
     */
    public function __construct()
    {
        abort(404);
    }
}
