<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $donations = $user->donations()
            ->with('campaign')
            ->latest()
            ->paginate(10);

        $totals = [
            'amount' => (float) $user->donations()->where('status', 'completed')->sum('amount'),
            'count' => $user->donations()->where('status', 'completed')->count(),
            'campaigns' => $user->donations()->where('status', 'completed')->distinct('campaign_id')->count('campaign_id'),
        ];

        return view('front.account', compact('user', 'donations', 'totals'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validateWithBag('updateProfile', [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email:rfc', 'max:191', Rule::unique('users')->ignore($user->id)],
        ]);

        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        if (! $user->hasVerifiedEmail()) {
            $user->sendEmailVerificationNotification();
        }

        flash()->success(__('front.account_updated'));

        return redirect()->route('front.account');
    }
}
