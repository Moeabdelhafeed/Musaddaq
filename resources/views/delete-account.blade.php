@extends('layouts.auth')

@section('title', session('locale') == 'ar' ? env('APP_NAME_AR') . ' - حذف الحساب' : env('APP_NAME_EN') . ' - Delete Account')

@section('content')

    <div class="flex p-8 justify-center min-h-screen relative z-10">
        <div class="bg-white p-8 rounded shadow-md w-full max-w-4xl mt-10 mb-10 overflow-y-auto"
            style="height: fit-content;">

            <div class="flex justify-center mb-6">
                <img src="{{ asset('images/brand/logo.png') }}" alt="logo" class="h-16">
            </div>

            <h1 class="text-3xl font-bold mb-6 text-center text-red-600">
                {{ session('locale') == 'ar' ? 'حذف الحساب' : 'Delete Account' }}
            </h1>

            <div class="text-gray-700 leading-relaxed text-sm md:text-base text-center">
                @if(session('locale') == 'ar')
                    <p class="mb-4">
                        إذا كنت ترغب في حذف حسابك وجميع البيانات المرتبطة به من نظامنا، يرجى التواصل مع الإدارة.
                    </p>
                    <p class="mb-4 font-semibold">
                        لطلب حذف الحساب، يرجى الاتصال بالرقم التالي أو التواصل عبر الواتساب:
                    </p>
                    <div class="bg-gray-100 p-6 rounded-lg inline-block my-4">
                        <a href="tel:962787140304" class="text-3xl font-bold text-gray-800" dir="ltr">+962 787 140 304</a>
                    </div>
                    <p class="mt-6 text-sm text-gray-500">
                        سيقوم فريقنا بمعالجة طلبك وحذف بياناتك في أقرب وقت ممكن.
                    </p>
                @else
                    <p class="mb-4">
                        If you wish to delete your account and all associated data from our system, please contact the
                        administration.
                    </p>
                    <p class="mb-4 font-semibold">
                        To request account deletion, please call or WhatsApp the following number:
                    </p>
                    <div class="bg-gray-100 p-6 rounded-lg inline-block my-4">
                        <a href="tel:962787140304" class="text-3xl font-bold text-gray-800" dir="ltr">+962 787 140 304</a>
                    </div>
                    <p class="mt-6 text-sm text-gray-500">
                        Our team will process your request and delete your data as soon as possible.
                    </p>
                @endif
            </div>

        </div>

        <!-- Language Switcher -->
        <div class="fixed bottom-5 end-5 ">
            <form action="{{ route('admin.settings.locale') }}" method="POST">
                @csrf
                @if(session('locale') == 'en')
                    <input type="hidden" name="locale" value="ar">
                    <button
                        class="button px-4 py-2 bg-slate-800 text-white rounded cursor-pointer hover:bg-slate-700 transition"
                        type="submit">
                        العربية
                    </button>
                @else
                    <input type="hidden" name="locale" value="en">
                    <button
                        class="button px-4 py-2 bg-slate-800 text-white rounded cursor-pointer hover:bg-slate-700 transition"
                        type="submit">
                        English
                    </button>
                @endif

            </form>
        </div>
    </div>

@endsection