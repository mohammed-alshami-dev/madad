<?php

namespace App\Http\Controllers\Dashboard;

use App\Support\ImageStore;
use App\Models\Campaign;
use App\Models\Payment;
use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Subscription;

class DashboardController extends Controller
{
    // public function index()
    // {
    //     return view('dashboard');
    // }

    public function index()
    {
        $completed = Payment::where('status', 'completed');

        $stats = [
            'raised' => (float) (clone $completed)->sum('amount'),
            'donations' => (clone $completed)->count(),
            'campaigns' => Campaign::where('status', 'active')->count(),
            'donors' => User::where('type', '!=', 'admin')->count(),
            'subscribers' => Subscription::count(),
            'messages' => Message::count(),
        ];

        $campaigns = Campaign::with('donations')->where('status', 'active')->latest()->get();
        $recentDonations = Payment::with(['donor', 'campaign'])->latest()->take(8)->get();
        $recentMessages = Message::latest()->take(5)->get();

        // Completed donations per day for the last 30 days.
        $from = now()->subDays(29)->startOfDay();
        $daily = (clone $completed)->where('created_at', '>=', $from)
            ->selectRaw('DATE(created_at) as day, SUM(amount) as total')
            ->groupBy('day')
            ->pluck('total', 'day');
        $chart = collect(range(0, 29))->mapWithKeys(function ($i) use ($from, $daily) {
            $day = $from->copy()->addDays($i)->toDateString();

            return [$day => (float) ($daily[$day] ?? 0)];
        });

        return view('dashboard', compact('stats', 'campaigns', 'recentDonations', 'recentMessages', 'chart'));
    }

    public function subscription()
    {
        $subscriptions = Subscription::latest()->paginate(config('app.page_size'));
        return view('dashboard.subscriptions', compact('subscriptions'));
    }

    public function messages()
    {
        $messages = Message::latest()->paginate(config('app.page_size'));
        return view('dashboard.messages', compact('messages'));
    }

    public function deleteMessage(Message $message)
    {
        $message->delete();
        flash()->success(__('admin.deleted'));
        return redirect()->route('dashboard.messages');
    }

    public function settings()
    {
        $groups = config('settings_fields');
        $values = Setting::pluck('value', 'key')->toArray();

        return view('dashboard.settings', compact('groups', 'values'));
    }

    public function settings_update(Request $request)
    {
        $rules = [];
        $attributes = [];
        $fields = collect(config('settings_fields'))->collapse();

        foreach ($fields as $key => $field) {
            $rule = match ($field['type']) {
                'image' => 'nullable|image|max:4096',
                'email' => 'nullable|email:rfc|max:191',
                'url' => 'nullable|url:http,https|max:255',
                'textarea' => 'nullable|string|max:2000',
                default => 'nullable|string|max:255',
            };

            foreach ($this->settingKeys($key, $field) as $settingKey) {
                $rules[$settingKey] = $rule;
                $attributes[$settingKey] = __('admin.setting_' . $key);
            }
        }

        $data = $request->validate($rules, [], $attributes);

        foreach ($fields as $key => $field) {
            if ($field['type'] === 'image') {
                if ($request->hasFile($key)) {
                    delete_upload(Setting::where('key', $key)->value('value'));
                    Setting::updateOrCreate(['key' => $key], ['value' => ImageStore::store($request->file($key), 'uploads/settings')]);
                } elseif ($request->boolean("remove_$key")) {
                    delete_upload(Setting::where('key', $key)->value('value'));
                    Setting::where('key', $key)->delete();
                }

                continue;
            }

            foreach ($this->settingKeys($key, $field) as $settingKey) {
                $value = trim((string) ($data[$settingKey] ?? ''));

                // Empty means "use the default text", so remove the override.
                if ($value === '') {
                    Setting::where('key', $settingKey)->delete();
                } else {
                    Setting::updateOrCreate(['key' => $settingKey], ['value' => $value]);
                }
            }
        }

        flash()->success(__('admin.updated'));

        return redirect()->route('dashboard.settings');
    }

    private function settingKeys(string $key, array $field): array
    {
        if (empty($field['translatable'])) {
            return [$key];
        }

        return array_map(fn ($locale) => "{$key}_{$locale}", array_keys(\LaravelLocalization::getSupportedLocales()));
    }
}
