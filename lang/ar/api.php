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



    // Delegation
    'delegation_created' => 'تم إنشاء التوكيل بنجاح',
    'delegation_not_found' => 'التوكيل غير موجود',
    'delegation_signed' => 'تم توقيع التوكيل بنجاح',
    'delegation_suspended' => 'تم تعليق التوكيل بنجاح',
    'delegation_reactivated' => 'تم إعادة تفعيل التوكيل بنجاح',
    'delegation_terminated' => 'تم إنهاء التوكيل بنجاح',
    'delegation_not_pending' => 'التوكيل ليس في حالة انتظار',
    'delegation_not_active' => 'التوكيل غير فعال',
    'delegation_not_suspended' => 'التوكيل غير معلق',
    'delegation_already_terminated' => 'التوكيل منتهي بالفعل',
    'delegation_not_found_or_inactive' => 'التوكيل غير موجود أو غير فعال',
    'cannot_delegate_to_yourself' => 'لا يمكن إنشاء توكيل لنفسك',
    'cannot_delegate_to_admin' => 'لا يمكن إنشاء توكيل للمشرف',
    'delegate_not_verified' => 'الوكيل غير موثق',
    'property_already_delegated' => 'واحد أو أكثر من العقارات مخصصة بالفعل لتوكيل فعال',
    'property_not_in_delegation' => 'العقار المحدد غير مخصص لهذا التوكيل',
    'cannot_create_contract_with_owner' => 'لا يمكن إنشاء عقد مع مالك العقار',
    'no_active_delegation' => 'لا يوجد توكيل فعال',
    'unauthorized_delegation' => 'غير مصرح لك بإدارة هذا التوكيل',
    'delegation_id_required' => 'معرف التوكيل مطلوب',
    'contract_created' => 'تم إنشاء العقد بنجاح',
    'cannot_terminate_delegation_contract_as_owner' => 'لا يمكنك إنهاء عقد توكيل كمالك. يجب إنهاء التوكيل أولاً.',
    'delegation_has_active_contract' => 'هذا التوكيل لديه عقد فعال بالفعل',
    'delegation_declined' => 'تم رفض التوكيل بنجاح',
    'delegation_cannot_decline' => 'لا يمكن رفض التوكيل في حالته الحالية',
    'delegation_termination_requested' => 'تم طلب إنهاء التوكيل. بانتظار قرار الطرف الآخر.',
    'delegation_termination_accepted' => 'تم قبول إنهاء التوكيل',
    'delegation_termination_rejected' => 'تم رفض إنهاء التوكيل',
    'delegation_termination_already_requested' => 'لقد قمت بطلب إنهاء هذا التوكيل بالفعل',
    'delegation_not_terminating' => 'لا يوجد طلب إنهاء معلق لهذا التوكيل',
    'cannot_decide_own_delegation_termination_request' => 'لا يمكنك اتخاذ قرار بشأن طلب الإنهاء الذي قدمته',

    // SMS Messages
    // FAQ
    'faqs_fetched' => 'تم جلب الأسئلة الشائعة بنجاح',

    'otp_message' => 'رمز التحقق الخاص بك هو: :otp',
    'contract_created_owner_sms' => 'تم إنشاء العقد بنجاح',
    'contract_created_tenant_sms' => 'تم إنشاء عقد جديد لك',
    'delegate_contract_created_owner_sms' => 'تم إنشاء عقد جديد بواسطة وكيلك',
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
        'delegation_created' => [
            'title' => 'طلب توكيل جديد',
            'body' => 'لقد تلقيت طلب توكيل جديد.',
        ],
        'delegation_activated' => [
            'title' => 'تم تفعيل التوكيل',
            'body' => 'تم تفعيل التوكيل الخاص بك.',
        ],
        'delegation_suspended' => [
            'title' => 'تم تعليق التوكيل',
            'body' => 'تم تعليق التوكيل الخاص بك من قبل مالك العقار.',
        ],
        'delegation_terminated' => [
            'title' => 'تم إنهاء التوكيل',
            'body' => 'تم إنهاء التوكيل الخاص بك من قبل مالك العقار.',
        ],
        'delegation_terminated_tenant' => [
            'title' => 'تغيير إدارة العقد',
            'body' => 'تم نقل إدارة عقدك إلى مالك العقار.',
        ],
        'delegate_contract_created' => [
            'title' => 'عقد جديد من الوكيل',
            'body' => 'قام وكيلك بإنشاء عقد إيجار جديد نيابة عنك.',
        ],
        'delegation_modified' => [
            'title' => 'تم تعديل التوكيل',
            'body' => 'تم تعديل اتفاقية التوكيل الخاصة بك من قبل مالك العقار.',
        ],
        'delegation_declined' => [
            'title' => 'تم رفض التوكيل',
            'body' => 'قام الوكيل برفض طلب التوكيل الخاص بك.',
        ],
        'delegation_termination_request' => [
            'title' => 'طلب إنهاء توكيل',
            'body' => 'تم تقديم طلب إنهاء لتوكيلك. يرجى المراجعة واتخاذ قرار.',
        ],
        'delegation_termination_rejected' => [
            'title' => 'تم رفض إنهاء التوكيل',
            'body' => 'قام الطرف الآخر برفض طلب الإنهاء. التوكيل لا يزال فعالاً.',
        ],
    ],
];
