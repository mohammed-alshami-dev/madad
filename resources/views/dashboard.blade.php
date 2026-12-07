<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('admin.dash') }}</h2>
            <a href="{{ route('front.index') }}" target="_blank" class="text-sm text-gray-600 hover:text-gray-900">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i>{{ __('admin.view_site') }}
            </a>
        </div>
    </x-slot>

    @php
        $cards = [
            ['label' => __('admin.total_raised'), 'value' => money($stats['raised']), 'icon' => 'fa-dollar-sign', 'color' => 'bg-emerald-600'],
            ['label' => __('admin.completed_donations'), 'value' => number_format($stats['donations']), 'icon' => 'fa-circle-check', 'color' => 'bg-amber-500'],
            ['label' => __('admin.active_campaigns'), 'value' => number_format($stats['campaigns']), 'icon' => 'fa-hand-holding-heart', 'color' => 'bg-teal-700'],
            ['label' => __('admin.donors'), 'value' => number_format($stats['donors']), 'icon' => 'fa-users', 'color' => 'bg-sky-600'],
            ['label' => __('admin.subscriptions'), 'value' => number_format($stats['subscribers']), 'icon' => 'fa-envelope-open-text', 'color' => 'bg-violet-600'],
            ['label' => __('admin.messages'), 'value' => number_format($stats['messages']), 'icon' => 'fa-comments', 'color' => 'bg-rose-600'],
        ];
        $max = max(1, $chart->max());
    @endphp

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Stat cards -->
            <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
                @foreach ($cards as $card)
                    <div class="bg-white shadow-sm rounded-lg p-4 flex items-center gap-3">
                        <div class="w-11 h-11 shrink-0 rounded-lg {{ $card['color'] }} text-white flex items-center justify-center">
                            <i class="fa-solid {{ $card['icon'] }}"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xl font-bold text-gray-800" dir="ltr">{{ $card['value'] }}</div>
                            <div class="text-xs text-gray-500 truncate">{{ $card['label'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Donations chart -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-4">{{ __('admin.last_30_days') }}</h3>
                <div class="flex items-end gap-1 h-40" dir="ltr">
                    @foreach ($chart as $day => $total)
                        <div class="flex-1 h-full flex items-end group relative">
                            <div class="w-full rounded-t {{ $total > 0 ? 'bg-emerald-500' : 'bg-gray-200' }}"
                                style="height: {{ $total > 0 ? max(4, round($total / $max * 100)) : 2 }}%"></div>
                            <div class="hidden group-hover:block absolute bottom-full mb-1 left-1/2 -translate-x-1/2 whitespace-nowrap bg-gray-800 text-white text-xs rounded px-2 py-1 z-10">
                                {{ $day }}: {{ money($total) }}
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-between text-xs text-gray-400 mt-2" dir="ltr">
                    <span>{{ $chart->keys()->first() }}</span><span>{{ $chart->keys()->last() }}</span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Campaign progress -->
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-semibold text-gray-800">{{ __('admin.campaign_progress') }}</h3>
                        <a href="{{ route('dashboard.campaigns.index') }}" class="text-sm text-indigo-600">{{ __('admin.view_all') }}</a>
                    </div>
                    <div class="space-y-4">
                        @forelse ($campaigns as $campaign)
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <a href="{{ route('dashboard.campaigns.edit', $campaign) }}" class="font-medium text-gray-700 hover:text-indigo-600 truncate">{{ $campaign->title_trans }}</a>
                                    <span class="text-gray-500 shrink-0 ms-2" dir="ltr">{{ money($campaign->raised) }} / {{ money($campaign->goal) }}</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-2">
                                    <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ $campaign->progress }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm">{{ __('admin.no_data') }}</p>
                        @endforelse
                    </div>
                </div>

                <!-- Recent donations -->
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-semibold text-gray-800">{{ __('admin.recent_donations') }}</h3>
                        <a href="{{ route('dashboard.donations') }}" class="text-sm text-indigo-600">{{ __('admin.view_all') }}</a>
                    </div>
                    <table class="w-full text-sm">
                        <tbody>
                            @forelse ($recentDonations as $donation)
                                <tr class="border-b last:border-0">
                                    <td class="py-2">{{ $donation->donor?->name ?? __('admin.anonymous') }}</td>
                                    <td class="py-2 text-gray-500 truncate max-w-[12rem]">{{ $donation->campaign?->title_trans ?? '—' }}</td>
                                    <td class="py-2 font-medium" dir="ltr">{{ money($donation->amount) }}</td>
                                    <td class="py-2">@include('dashboard.partials.status', ['status' => $donation->status])</td>
                                </tr>
                            @empty
                                <tr><td class="py-2 text-gray-500">{{ __('admin.no_data') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent messages -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-gray-800">{{ __('admin.recent_messages') }}</h3>
                    <a href="{{ route('dashboard.messages') }}" class="text-sm text-indigo-600">{{ __('admin.view_all') }}</a>
                </div>
                @forelse ($recentMessages as $message)
                    <div class="border-b last:border-0 py-2 text-sm">
                        <div class="flex justify-between">
                            <span class="font-medium">{{ $message->name }} — {{ $message->subject }}</span>
                            <span class="text-gray-400" dir="ltr">{{ $message->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-gray-600 truncate">{{ $message->message }}</p>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">{{ __('admin.no_data') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
