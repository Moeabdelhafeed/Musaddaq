<?php

return [
    // Auth and user
    'user_registered' => 'تم تسجيل المستخدم بنجاح',
    'user_not_found' => 'المستخدم غير موجود',
    'user_not_verified' => 'المستخدم غير مُوثَّق',
    'login_successful' => 'تم تسجيل الدخول بنجاح',
    'logout_successful' => 'تم تسجيل الخروج بنجاح',
    'invalid_credentials' => 'بيانات الاعتماد غير صحيحة',
    'operation_successful' => 'تم العمل بنجاح',
    'something_went_wrong' => 'هناك خطأ ما',
    'forgot_password_otp_sent' => 'تم إرسال رمز التحقق لتغيير كلمة المرور بنجاح',
    'forgot_password_otp_verified' => 'تم التحقق من رمز التحقق لتغيير كلمة المرور بنجاح',
    'forgot_password_changed' => 'تم تغيير كلمة المرور بنجاح',
    'invalid_old_password' => 'كلمة المرور القديمة غير صحيحة',
    'password_changed' => 'تم تغيير كلمة المرور بنجاح',
    'account_deleted_successfully' => 'تم حذف الحساب بنجاح',
    'account_deletion_disabled' => 'حذف الحساب معطل حالياً',

    // Admin/User access
    'unauthorized_admin' => 'وصول غير مصرح به للمشرف',
    'unauthorized_user' => 'وصول غير مصرح به للمستخدم',
    'user_not_admin' => 'المستخدم ليس مشرفًا',
    'unauthorized_verified' => 'وصول غير مصرح به (التحقق)',
    'cannot_create_contract_with_admin' => 'لا يمكن إنشاء عقد مع المشرف',

    // OTP
    'otp_sent' => 'تم إرسال رمز التحقق بنجاح',
    'invalid_otp' => 'رمز التحقق غير صالح',
    'otp_verified' => 'تم التحقق من رمز التحقق بنجاح',

    // Locale
    'please_set_the_accept_language_header' => 'يرجى تحديد اللغة المقبولة',
    'unauthorized_x_api_token' => 'وصول غير مصرح به (X-API-TOKEN)',

    // Phone Number
    'phone_number_exists' => 'رقم الهاتف موجود',
    'phone_number_not_exists' => 'رقم الهاتف غير موجود',

    // ID
    'invalid_id' => 'البطاقة غير صالحة',
    'id_already_confirmed' => 'البطاقة موجودة بالفعل',
    'user_must_be_18_or_older' => 'يجب أن يكون المستخدم 18 عاماً أو أكبر',

    // Change Phone
    'change_phone_otp_sent' => 'تم إرسال رمز التحقق لتغيير رقم الهاتف بنجاح',
    'change_phone_otp_verified' => 'تم التحقق من رمز التحقق لتغيير رقم الهاتف بنجاح',
    'change_phone_changed' => 'تم تغيير رقم الهاتف بنجاح',

    // Policy
    'policy_not_agreed' => 'لم يتم الموافقة على السياسة',

    // Certificate
    'certificate_created' => 'تم إنشاء الشهادة بنجاح',
    'certificate_already_requested' => 'تم طلب الشهادة بالفعل',
    'requests_fetched' => 'تم جلب الطلبات بنجاح',
    'contract_certificate_created' => 'تم إنشاء الشهادة العقدية بنجاح',
    'contract_certificate_already_requested' => 'تم طلب الشهادة العقدية بالفعل',
    'certificate_request_in_process' => 'طلب الشهادة قيد المعالجة. سيتم إخطارك بمجرد جاهزيتها بعد الدفع.',
    'contract_certificate_request_in_process' => 'طلب الشهادة العقدية قيد المعالجة. سيتم إخطارك بمجرد جاهزيتها بعد الدفع.',
    'contract_certificate_already_paid' => 'تم دفع الشهادة العقدية بالفعل',

    // Translation
    'translation_updated' => 'تم تحديث الترجمة بنجاح',
    'translation_created' => 'تم إنشاء الترجمة بنجاح',

    // Contract
    'contract_not_found' => 'العقد غير موجود',
    'contract_expired' => 'انتهت صلاحية العقد',
    'contract_accepted' => 'تم قبول العقد بنجاح',
    'contract_declined' => 'تم رفض العقد بنجاح',
    'contract_already_terminated' => 'تم إنهاء العقد بالفعل',
    'contract_already_terminated_by_both_parties' => 'تم إنهاء العقد بالفعل من قبل كلا الطرفين',
    'contract_already_terminated_by_owner' => 'تم إنهاء العقد بالفعل من قبل المالك',
    'contract_already_terminated_by_tenant' => 'تم إنهاء العقد بالفعل من قبل المستأجر',
    'duration_not_compatible_with_payment_term' => 'مدة العقد غير متوافقة مع شروط الدفع',
    'cannot_create_contract_with_yourself' => 'لا يمكن إنشاء عقد مع نفسك',
    'tenant_not_verified' => 'المستأجر غير موثق',
    'cannot_decide_own_termination_request' => 'لا يمكن اتخاذ قرار بشأن طلب إنهاء خاص بك',
    'contract_not_pending' => 'العقد ليس معلقاً ولا يمكن إلغاؤه',
    'contract_cancelled' => 'تم إلغاء العقد بنجاح',

    // Payment
    'payment_not_found' => 'الدفعة غير موجودة',
    'payment_amount_exceeds_remaining' => 'مبلغ الدفعة يتجاوز المبلغ المتبقي',
    'payment_paid' => 'تم دفع الدفعة بنجاح',



    // SMS Messages
    'otp_message' => 'رمز التحقق الخاص بك هو: :otp',
    'contract_created_owner_sms' => 'تم إنشاء العقد بنجاح',
    'contract_created_tenant_sms' => 'تم إنشاء عقد جديد لك',
    'certificate_link_msg' => 'تم إنشاء الشهادة بنجاح. الرابط: :link',
    'contract_certificate_link_msg' => 'تم إنشاء الشهادة العقدية بنجاح. الرابط: :link',

    // Notifications
    'notifications' => [
        'welcome' => [
            'title' => 'مرحباً بك في مصدق!',
            'body' => 'يسعدنا انضمامك إلينا.',
        ],
        'new_contract_proposal' => [
            'title' => 'مقترح عقد جديد',
            'body' => 'لقد تلقيت مقترح عقد جديد.',
        ],
        'contract_accepted' => [
            'title' => 'تم قبول العقد',
            'body' => 'تم قبول العقد الخاص بك.',
        ],
        'contract_declined' => [
            'title' => 'تم رفض العقد',
            'body' => 'تم رفض مقترح العقد الخاص بك.',
        ],
        'contract_termination_request' => [
            'title' => 'طلب إنهاء عقد',
            'body' => 'تم طلب إنهاء العقد.',
        ],
        'contract_terminated' => [
            'title' => 'تم إنهاء العقد',
            'body' => 'تم إنهاء العقد.',
        ],
        'payment_due_reminder' => [
            'title' => 'تذكير بالدفع',
            'body' => 'تذكير: موعد دفع الدفعة يستحق خلال 5 أيام.',
        ],
        'payment_overdue' => [
            'title' => 'تذكير بالدفع',
            'body' => 'الدفعة مستحقة الدفع.',
        ],
        'payment_received_tenant' => [
            'title' => 'تم الدفع بنجاح',
            'body' => 'تمت عملية الدفع بنجاح!',
        ],
        'payment_received_owner' => [
            'title' => 'تم استلام الدفعة',
            'body' => 'لقد تلقيت دفعة.',
        ],
        'certificate_ready' => [
            'title' => 'الشهادة جاهزة',
            'body' => 'الشهادة جاهزة.',
        ],
        'contract_certificate_ready' => [
            'title' => 'الشهادة العقدية جاهزة',
            'body' => 'الشهادة العقدية جاهزة.',
        ],
        'contract_created' => [
            'title' => 'تم إنشاء العقد',
            'body' => 'تم إنشاء العقد الخاص بك بنجاح.',
        ],
    ],
];
