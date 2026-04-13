<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function home(Request $request)
    {
        $user = Auth::user();

        return response()->json([
            'status' => 'success',
            'message' => 'selamat datang ' . $user->name
        ], 200);
    }
}
