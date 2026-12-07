@extends('front.app')
@php $pageTitle = __('front.nav_contact'); @endphp
@section('title', $pageTitle . ' | ' . config('app.name' . (app()->getLocale() === 'ar' ? '_ar' : '')))
@section('content')
    @include('front.partials.page-header', ['title' => $pageTitle])

    @php
        $contactItems = array_filter([
            ['icon' => 'fa-phone-alt', 'label' => __('front.call_us_label'), 'value' => setting('call_us'), 'href' => 'tel:' . preg_replace('/[^0-9+]/', '', (string) setting('call_us')), 'ltr' => true],
            ['icon' => 'fa-envelope', 'label' => __('front.mail_us_label'), 'value' => setting('email') ?: setting('mail_us'), 'href' => 'mailto:' . (setting('email') ?: setting('mail_us')), 'ltr' => true],
            ['icon' => 'fa-map-marker-alt', 'label' => __('front.address_label'), 'value' => setting('address'), 'href' => null, 'ltr' => false],
        ], fn ($item) => filled($item['value']));
    @endphp

    <div class="container-fluid py-5">
        <div class="container">
            @if ($contactItems)
                <div class="row g-4 mb-5 justify-content-center">
                    @foreach ($contactItems as $item)
                        <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.{{ $loop->iteration }}s">
                            <div class="contact-card d-flex align-items-center bg-light h-100 p-4">
                                <div class="btn-lg-square bg-primary flex-shrink-0 me-3">
                                    <i class="fa {{ $item['icon'] }} text-dark fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">{{ $item['label'] }}</h6>
                                    @if ($item['href'])
                                        <a class="text-body" href="{{ $item['href'] }}"><bdi>{{ $item['value'] }}</bdi></a>
                                    @else
                                        <span>{{ $item['value'] }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="row g-5">
                <div class="col-lg-5 wow fadeIn" data-wow-delay="0.1s">
                    <p class="section-title bg-white text-start text-primary pe-3">{{ __('front.contact_label') }}</p>
                    <h1 class="display-6 mb-4">{{ __('front.contact_title') }}</h1>
                    <p class="mb-4">{{ __('front.contact_description') }}</p>
                    <iframe class="w-100" title="{{ __('front.address') }}"
                        src="https://maps.google.com/maps?q=Gaza%20Strip&z=10&output=embed&hl={{ app()->getLocale() }}"
                        style="height: 320px; border: 0;" loading="lazy" allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="col-lg-7 wow fadeIn" data-wow-delay="0.3s">
                    <div class="bg-light p-4 p-md-5 h-100">
                        <form action="{{ route('front.contact.send') }}" method="POST" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name"
                                            placeholder="{{ __('front.your_name') }}" value="{{ old('name', auth()->user()?->name) }}" maxlength="100" required>
                                        <label for="name">{{ __('front.your_name') }}</label>
                                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                            placeholder="{{ __('front.your_email') }}" value="{{ old('email', auth()->user()?->email) }}" maxlength="191" required dir="ltr">
                                        <label for="email">{{ __('front.your_email') }}</label>
                                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" id="subject"
                                            placeholder="{{ __('front.subject') }}" value="{{ old('subject') }}" maxlength="150" required>
                                        <label for="subject">{{ __('front.subject') }}</label>
                                        @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea name="message" class="form-control @error('message') is-invalid @enderror" placeholder="{{ __('front.message') }}"
                                            id="message" style="height: 220px" maxlength="2000" required>{{ old('message') }}</textarea>
                                        <label for="message">{{ __('front.message') }}</label>
                                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary py-3 px-5" type="submit">
                                        <i class="fa fa-paper-plane me-2"></i>{{ __('front.send_message') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('front.partials.newsletter')
@endsection
