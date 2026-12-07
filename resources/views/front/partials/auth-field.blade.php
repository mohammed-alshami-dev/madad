{{-- Floating input. Expects $name, $label; optional $type, $value, $autocomplete, $autofocus, $ltr. --}}
<div class="form-floating mb-3">
    <input type="{{ $type ?? 'text' }}" name="{{ $name }}" id="{{ $name }}"
        class="form-control @error($name) is-invalid @enderror" placeholder="{{ $label }}"
        @if (($type ?? 'text') !== 'password') value="{{ old($name, $value ?? '') }}" @endif
        @if ($ltr ?? in_array($type ?? 'text', ['email', 'password'])) dir="ltr" @endif
        autocomplete="{{ $autocomplete ?? 'off' }}" {{ ! empty($autofocus) ? 'autofocus' : '' }} required>
    <label for="{{ $name }}">{{ $label }}</label>
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
