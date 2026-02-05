<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $ads = Ad::withCount(['clicks', 'impressions'])
            ->orderByDesc('created_at')
            ->get();

        return view('dashboard', compact('ads'));
    }
}
