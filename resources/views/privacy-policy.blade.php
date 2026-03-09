@extends('layouts.auth')

@section('title', session('locale') == 'ar' ? env('APP_NAME_AR') . ' - سياسة الخصوصية' : env('APP_NAME_EN') . ' - Privacy Policy')

@section('content')

    <div class="flex p-8 justify-center min-h-screen relative z-10">
        <div class="bg-white p-8 rounded shadow-md w-full max-w-4xl mt-10 mb-10 overflow-y-auto"
            style="height: fit-content;">

            <div class="flex justify-center mb-6">
                <img src="{{ asset('images/brand/logo.png') }}" alt="logo" class="h-16">
            </div>

            <h1 class="text-3xl font-bold mb-6 text-center text-web-primary">
                {{ session('locale') == 'ar' ? 'سياسة الخصوصية' : 'Privacy Policy' }}
            </h1>

            <div class="text-gray-700 leading-relaxed text-sm md:text-base">
                @if(session('locale') == 'ar')
                    <p class="mb-4">
                        مرحباً بكم في صفحة سياسة الخصوصية الخاصة بنا. نحن نقدر ثقتكم بنا ونلتزم بحماية بياناتكم الشخصية ونقدر
                        خصوصيتكم بشدة.
                    </p>
                    <h2 class="text-xl font-semibold mb-2 mt-4 text-web-primary">1. جمع المعلومات</h2>
                    <p class="mb-4">
                        نحن نجمع المعلومات التي تقدمها لنا مباشرة، مثل عند إنشاء حساب، أو تحديث ملفك الشخصي، أو استخدام خدماتنا،
                        وهذا يشمل الاسم والبريد الإلكتروني ورقم الهاتف.
                    </p>
                    <h2 class="text-xl font-semibold mb-2 mt-4 text-web-primary">2. استخدام المعلومات</h2>
                    <p class="mb-4">
                        نستخدم المعلومات التي نجمعها لتقديم خدماتنا وصيانتها وتحسينها، وكذلك للتواصل معك حول التحديثات والعروض
                        لضمان الحصول على أفضلب تجربة مستخدم.
                    </p>
                    <h2 class="text-xl font-semibold mb-2 mt-4 text-web-primary">3. مشاركة المعلومات</h2>
                    <p class="mb-4">
                        لا نشارك معلوماتك الشخصية مع أطراف ثالثة إلا في الحالات التي يتطلبها القانون أو لتقديم خدماتنا بالتعاون
                        مع شركاء موثوقين، فنحن لا نبيع بيانتك لأي جهة.
                    </p>
                    <h2 class="text-xl font-semibold mb-2 mt-4 text-web-primary">4. أمن البيانات</h2>
                    <p class="mb-4">
                        نتخذ تدابير أمنية معقولة لحماية معلوماتك من الوصول غير المصرح به أو التغيير أو الإفصاح أو الإتلاف.
                        نستخدم تقنيات حديثة لضمان ذلك.
                    </p>
                    <h2 class="text-xl font-semibold mb-2 mt-4 text-web-primary">5. التغييرات على سياسة الخصوصية</h2>
                    <p class="mb-4">
                        قد نقوم بتحديث سياسة الخصوصية هذه من وقت لآخر. سنعلمك بأي تغييرات جوهرية عن طريق نشر السياسة الجديدة على
                        هذه الصفحة. يرجى مراجعتها باستمرار.
                    </p>
                @else
                    <p class="mb-4">
                        Welcome to our Privacy Policy page. We value your trust and are committed to protecting your personal
                        data and highly respect your privacy.
                    </p>
                    <h2 class="text-xl font-semibold mb-2 mt-4 text-web-primary">1. Information Collection</h2>
                    <p class="mb-4">
                        We collect information you provide directly to us, such as when you create an account, update your
                        profile, or use our services. This includes your name, email, and phone number.
                    </p>
                    <h2 class="text-xl font-semibold mb-2 mt-4 text-web-primary">2. Use of Information</h2>
                    <p class="mb-4">
                        We use the information we collect to provide, maintain, and improve our services, as well as to
                        communicate with you about updates and offers to ensure the best user experience.
                    </p>
                    <h2 class="text-xl font-semibold mb-2 mt-4 text-web-primary">3. Sharing of Information</h2>
                    <p class="mb-4">
                        We do not share your personal information with third parties except as required by law or to provide our
                        services in cooperation with trusted partners. We never sell your data.
                    </p>
                    <h2 class="text-xl font-semibold mb-2 mt-4 text-web-primary">4. Data Security</h2>
                    <p class="mb-4">
                        We take reasonable security measures to protect your information against unauthorized access,
                        alteration, disclosure, or destruction using the latest technologies.
                    </p>
                    <h2 class="text-xl font-semibold mb-2 mt-4 text-web-primary">5. Changes to Privacy Policy</h2>
                    <p class="mb-4">
                        We may update this Privacy Policy from time to time. We will notify you of any material changes by
                        posting the new policy on this page. Please review this periodically.
                    </p>
                @endif
            </div>

        </div>

        <!-- Language Switcher copied from login page -->
        <div class="fixed bottom-5 end-5 ">
            <form action="{{ route('admin.settings.locale') }}" method="POST">
                @csrf
                @if(session('locale') == 'en')
                    <input type="hidden" name="locale" value="ar">
                    <button class="button px-4 py-2 bg-slate-800 text-white rounded cursor-pointer" type="submit">
                        العربية
                    </button>
                @else
                    <input type="hidden" name="locale" value="en">
                    <button class="button px-4 py-2 bg-slate-800 text-white rounded cursor-pointer" type="submit">
                        English
                    </button>
                @endif

            </form>
        </div>
    </div>

@endsection