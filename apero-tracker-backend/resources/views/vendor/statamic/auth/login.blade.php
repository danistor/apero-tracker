@extends('statamic::outside')

@section('title', __('Log in'))

@section('content')
@include('statamic::partials.outside-logo')

<div class="max-w-xs rounded shadow-lg flex items-center justify-center relative mx-auto">
  <div class="outside-shadow absolute inset-0"></div>
  <div class="card auth-card w-full">

    {{-- Custom Demo Banner --}}
    <div class="mb-6 p-3 bg-blue-50 border border-blue-100 rounded text-center">
      <p class="text-xs font-bold text-blue-800 uppercase tracking-wide">Showcase App</p>
      <p class="text-xs text-blue-600 mt-1">Credentials auto-filled for you.</p>
    </div>

    {{-- We strip the Vue <login> wrapper to keep it simple and robust --}}
    <form method="POST" action="{{ route('statamic.cp.login') }}" class="email-login select-none">
      @csrf

      {{-- Email --}}
      <div class="mb-8">
        <label class="mb-2" for="input-email">{{ __('Email') }}</label>
        <input type="email" class="input-text" name="email" value="admin@apero-tracker.com" autofocus id="input-email">
      </div>

      {{-- Password --}}
      <div class="mb-8">
        <label class="mb-2" for="input-password">{{ __('Password') }}</label>
        <input type="password" class="input-text" name="password" value="Admin123!" id="input-password">
      </div>

      {{-- Actions --}}
      <div class="flex justify-between items-center">
        <label for="remember-me" class="flex items-center cursor-pointer">
          <input type="checkbox" name="remember" id="remember-me">
          <span class="ml-2">{{ __('Remember me') }}</span>
        </label>
        <button type="submit" class="btn-primary">
          {{ __('Log in') }}
        </button>
      </div>
    </form>
  </div>
</div>

<div class="w-full text-center mt-4 dark:mt-6">
  <a href="{{ route('statamic.cp.password.request') }}" class="forgot-password-link text-sm opacity-75 hover:opacity-100">
    {{ __('Forgot password?') }}
  </a>
</div>
@endsection