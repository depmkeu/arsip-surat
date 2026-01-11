<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    // seluruh controller agar bisa mengizinkan dan validasi (trait)
    use AuthorizesRequests, ValidatesRequests;
}
