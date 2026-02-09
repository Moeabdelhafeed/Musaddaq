@extends('layouts.auth')

@section('title',  session('locale') == 'ar' ?  env('APP_NAME_AR') . ' - ' . __('admin.login') : env('APP_NAME_EN') . ' - ' . __('admin.login'))

@section('content')

<div class="flex items-center justify-center h-screen flex-col">
    
    

    <div class="bg-white p-8 rounded shadow-md   w-full max-w-sm">

            <img src="{{ asset('images/brand/logo.png') }}" alt="logo" class="mb-6  ">
       
        @if($errors->any() || session('error'))
            <div class="bg-red-100 text-red-700 p-2 mb-4 rounded">
                {{ $errors->first()   }} {{session('error')}}
            </div>
        @endif
    
        <form method="POST" action="{{ route('login') }}">
            @csrf
    
            <div class="mb-4">
                <label class="label" for="phone_number">{{ __('admin.phone_number') }}</label>
                <input type="phone_number" name="phone_number" id="phone_number" value="{{ old('phone_number') }}" required
                    class="w-full input">
            </div>
    
            <div class="mb-6">
                <label class="label" for="password">{{ __('admin.password') }}</label>
                <input type="password" name="password" id="password" required
                    class="w-full input">
            </div>
    
            <button type="submit"
                class="w-full button">
                {{ __('admin.login') }}
            </button>
        </form>
    
    
    </div>
    
    <div class="fixed bottom-5 end-5 ">
        <form action="{{ route('admin.settings.locale') }}" method="POST">
            @csrf
            @if(session('locale') == 'en')
                <input type="hidden" name="locale" value="ar">
                <button class="button" type="submit" class="button">
                    العربية
                </button>
            @else
                <input type="hidden" name="locale" value="en">
                <button class="button" type="submit" class="button">
                    English
                </button>
            @endif

        </form>
    </div>
</div>
    
@endsection
