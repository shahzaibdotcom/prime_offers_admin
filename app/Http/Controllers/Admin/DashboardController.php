<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Offer;
use App\Models\Company;
use App\Models\Card;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'offers' => Offer::count(),
            'companies' => Company::count(),
            'cards' => Card::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
