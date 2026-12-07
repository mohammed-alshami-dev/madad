<!-- Newsletter Start -->
<div class="container-fluid bg-primary py-5 mt-5 wow fadeIn" data-wow-delay="0.1s" id="newsletter">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 text-center wow fadeIn" data-wow-delay="0.5s">
                <h1 class="display-6 mb-4">{{ setting('subscribe_title') }}</h1>
                <form action="{{ route('front.subscribe') }}" method="POST" class="position-relative w-100 mb-2">
                    @csrf
                    <input class="form-control border-0 w-100 ps-4 pe-5" type="email" name="email" required
                        placeholder="{{ __('front.subscribe_placeholder') }}" value="{{ old('email') }}" style="height: 60px;">
                    <button type="submit" aria-label="{{ __('front.subscribe_title') }}"
                        class="btn btn-lg-square shadow-none position-absolute top-0 end-0 mt-2 me-2"><i
                            class="fa fa-paper-plane text-primary fs-4"></i></button>
                </form>
                @error('email')
                    <p class="text-danger mb-1">{{ $message }}</p>
                @enderror
                <p class="mb-0">{{ __('front.subscribe_note') }}</p>
            </div>
        </div>
    </div>
</div>
<!-- Newsletter End -->
