@extends('front.app')
@php $pageTitle = __('front.nav_account'); @endphp
@section('title', $pageTitle . ' | ' . config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')))
@section('content')
    @include('front.partials.page-header', ['title' => $pageTitle])

    <div class="container-fluid py-5">
        <div class="container">
            @if (! $user->hasVerifiedEmail())
                <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                    <span>{{ __('front.verify_notice') }}</span>
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-secondary">{{ __('front.verify_resend') }}</button>
                    </form>
                </div>
            @endif
            @if (session('status') === 'verification-link-sent')
                <div class="alert alert-success mb-4">{{ __('front.verify_sent') }}</div>
            @endif
            @if (session('status') === 'password-updated')
                <div class="alert alert-success mb-4">{{ __('front.password_updated') }}</div>
            @endif

            <!-- Totals -->
            <div class="row g-4 mb-5">
                @foreach ([
                    ['icon' => 'fa-dollar-sign', 'value' => money($totals['amount']), 'label' => __('front.account_total')],
                    ['icon' => 'fa-circle-check', 'value' => number_format($totals['count']), 'label' => __('front.stat_donations')],
                    ['icon' => 'fa-hand-holding-heart', 'value' => number_format($totals['campaigns']), 'label' => __('front.account_campaigns')],
                ] as $item)
                    <div class="col-md-4">
                        <div class="d-flex align-items-center p-4 h-100 {{ $loop->iteration === 2 ? 'bg-secondary text-white' : 'bg-primary' }}">
                            <i class="fa {{ $item['icon'] }} fa-2x me-3 {{ $loop->iteration === 2 ? 'text-primary' : 'text-secondary' }}"></i>
                            <div>
                                <h3 class="mb-0 {{ $loop->iteration === 2 ? 'text-white' : '' }}"><bdi>{{ $item['value'] }}</bdi></h3>
                                <span>{{ $item['label'] }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row g-5">
                <!-- Donations history -->
                <div class="col-lg-8">
                    <p class="section-title bg-white text-start text-primary pe-3">{{ __('front.account_donations') }}</p>
                    @if ($donations->isEmpty())
                        <div class="bg-light p-5 text-center">
                            <p class="fs-5 mb-4">{{ __('front.account_no_donations') }}</p>
                            <a class="btn btn-primary py-3 px-5" href="{{ route('front.donations') }}">{{ __('front.view_all_campaigns') }}</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle bg-light mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('front.account_campaign') }}</th>
                                        <th>{{ __('front.account_amount') }}</th>
                                        <th>{{ __('front.account_status') }}</th>
                                        <th>{{ __('front.account_date') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($donations as $donation)
                                        <tr>
                                            <td>
                                                @if ($donation->campaign)
                                                    <a href="{{ route('front.donate', $donation->campaign_id) }}">{{ $donation->campaign->title_trans }}</a>
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td><bdi>{{ money($donation->amount) }}</bdi></td>
                                            <td>
                                                @php
                                                    $badge = ['completed' => 'bg-success', 'processing' => 'bg-warning text-dark', 'canceled' => 'bg-danger'][$donation->status] ?? 'bg-light text-dark';
                                                @endphp
                                                <span class="badge {{ $badge }}">{{ __('front.status_' . $donation->status) }}</span>
                                            </td>
                                            <td><bdi>{{ $donation->created_at?->format('Y-m-d') }}</bdi></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if ($donations->hasPages())
                            <div class="d-flex justify-content-center mt-4">{{ $donations->links() }}</div>
                        @endif
                    @endif
                </div>

                <!-- Account settings -->
                <div class="col-lg-4">
                    <div class="bg-light p-4 mb-4">
                        <h5 class="mb-3">{{ __('front.account_details') }}</h5>
                        <form method="POST" action="{{ route('front.account.update') }}">
                            @csrf
                            @method('PATCH')
                            <div class="form-floating mb-3">
                                <input type="text" name="name" id="acc_name" class="form-control @error('name', 'updateProfile') is-invalid @enderror"
                                    value="{{ old('name', $user->name) }}" placeholder="{{ __('front.your_name') }}" required maxlength="100">
                                <label for="acc_name">{{ __('front.your_name') }}</label>
                                @error('name', 'updateProfile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-floating mb-3">
                                <input type="email" name="email" id="acc_email" dir="ltr" class="form-control @error('email', 'updateProfile') is-invalid @enderror"
                                    value="{{ old('email', $user->email) }}" placeholder="{{ __('front.your_email') }}" required>
                                <label for="acc_email">{{ __('front.your_email') }}</label>
                                @error('email', 'updateProfile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2">{{ __('front.save') }}</button>
                        </form>
                    </div>

                    <div class="bg-light p-4">
                        <h5 class="mb-3">{{ __('front.change_password') }}</h5>
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            @method('PUT')
                            @foreach (['current_password' => 'current_password', 'password' => 'new_password', 'password_confirmation' => 'confirm_password'] as $field => $label)
                                <div class="form-floating mb-3">
                                    <input type="password" name="{{ $field }}" id="acc_{{ $field }}" dir="ltr"
                                        class="form-control @error($field, 'updatePassword') is-invalid @enderror"
                                        placeholder="{{ __("front.$label") }}" autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}" required>
                                    <label for="acc_{{ $field }}">{{ __("front.$label") }}</label>
                                    @error($field, 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            @endforeach
                            <button type="submit" class="btn btn-secondary w-100 py-2">{{ __('front.change_password') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
