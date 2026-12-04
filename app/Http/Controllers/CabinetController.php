<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Flight;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class CabinetController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            return view('cabinet.admin', [
                'users'   => User::count(),
                'flights' => Flight::count(),
                'tickets' => Ticket::count(),
                'revenue' => Ticket::sum('price'),
                'latest'  => Ticket::with(['user', 'flight'])->latest()->limit(5)->get(),
            ]);
        }

        if ($user->hasRole('passenger')) {
            return view('cabinet.passenger', [
                'tickets' => $user->tickets()->with(['flight', 'tariff'])->latest()->get(),
            ]);
        }

        if ($user->hasRole('author')) {
            return view('cabinet.author', [
                'own' => Blog::where('user_id', $user->id)->orderByDesc('dt_created')->get(),
            ]);
        }

        abort(403, 'Вашому обліковому запису не призначено роль.');
    }
}
