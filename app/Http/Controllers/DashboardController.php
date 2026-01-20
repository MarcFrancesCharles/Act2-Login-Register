<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user(); // Usuari logat

        if ($user->role === 'admin') {
            // Si és admin, agafem tots els usuaris
            $allUsers = User::all();
            return view('dashboard_admin', compact('allUsers'));
        } else {
            // Si no és admin, només passem la informació de l'usuari actual
            return view('dashboard_user', compact('user'));
        }
    }
}