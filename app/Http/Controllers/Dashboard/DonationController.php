<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Payment;

class DonationController extends Controller
{
    public function donor()
    {
        $donors = User::with('donations')->where('type', '!=', 'admin')->latest()->paginate(config('app.page_size'));
        return view('dashboard.donors', compact('donors'));
    }

    public function donation(Request $request)
    {
        $status = in_array($request->query('status'), ['completed', 'processing', 'canceled'], true) ? $request->query('status') : null;

        $donations = Payment::with(['donor', 'campaign'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(config('app.page_size'))
            ->withQueryString();
        return view('dashboard.donations', compact('donations'));
    }
}
