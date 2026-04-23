<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'category' => [
                    'name' => 'Getting Started',
                    'name_ar' => 'البدء',
                    'sort_order' => 0,
                    'status' => 1,
                ],
                'faqs' => [
                    [
                        'question' => 'What is Musaddaq?',
                        'question_ar' => 'ما هو مصدّق؟',
                        'answer' => 'Musaddaq is a platform for creating and managing rental contracts between property owners and tenants.',
                        'answer_ar' => 'مصدّق هو منصة لإنشاء وإدارة عقود الإيجار بين أصحاب العقارات والمستأجرين.',
                        'sort_order' => 0,
                        'status' => 1,
                    ],
                    [
                        'question' => 'How do I create an account?',
                        'question_ar' => 'كيف أنشئ حسابًا؟',
                        'answer' => 'Download the Musaddaq mobile app from the App Store or Google Play and register with your phone number.',
                        'answer_ar' => 'قم بتنزيل تطبيق مصدّق من متجر التطبيقات أو Google Play وسجّل باستخدام رقم هاتفك.',
                        'sort_order' => 1,
                        'status' => 1,
                    ],
                    [
                        'question' => 'Is Musaddaq available on web?',
                        'question_ar' => 'هل مصدّق متاح على الويب؟',
                        'answer' => 'Yes. You can log in at the web application using the same credentials from your mobile account. Account creation is only available on the mobile app.',
                        'answer_ar' => 'نعم. يمكنك تسجيل الدخول إلى تطبيق الويب باستخدام نفس بيانات حسابك في التطبيق. إنشاء الحساب متاح فقط على التطبيق.',
                        'sort_order' => 2,
                        'status' => 1,
                    ],
                ],
            ],
            [
                'category' => [
                    'name' => 'Rental Contracts',
                    'name_ar' => 'عقود الإيجار',
                    'sort_order' => 1,
                    'status' => 1,
                ],
                'faqs' => [
                    [
                        'question' => 'How do I create a rental contract?',
                        'question_ar' => 'كيف أنشئ عقد إيجار؟',
                        'answer' => 'Go to Contracts, tap "Create Contract", fill in the tenant information and property details, then both parties sign digitally.',
                        'answer_ar' => 'اذهب إلى العقود، اضغط على "إنشاء عقد"، أدخل بيانات المستأجر وتفاصيل العقار، ثم يوقّع الطرفان رقميًا.',
                        'sort_order' => 0,
                        'status' => 1,
                    ],
                    [
                        'question' => 'Can I cancel a contract after creating it?',
                        'question_ar' => 'هل يمكنني إلغاء العقد بعد إنشائه؟',
                        'answer' => 'You can cancel a contract only while it is still in "Pending" status and the tenant has not yet accepted it.',
                        'answer_ar' => 'يمكنك إلغاء العقد فقط عندما يكون في حالة "انتظار" ولم يقبله المستأجر بعد.',
                        'sort_order' => 1,
                        'status' => 1,
                    ],
                    [
                        'question' => 'How does contract termination work?',
                        'question_ar' => 'كيف يعمل إنهاء العقد؟',
                        'answer' => 'Either the owner or tenant can request termination. The other party must accept or reject the request. If accepted, the contract is terminated.',
                        'answer_ar' => 'يمكن لأي من المالك أو المستأجر طلب إنهاء العقد. يجب على الطرف الآخر قبول الطلب أو رفضه. في حال القبول، يُنهى العقد.',
                        'sort_order' => 2,
                        'status' => 1,
                    ],
                    [
                        'question' => 'How do I view my contracts?',
                        'question_ar' => 'كيف أعرض عقودي؟',
                        'answer' => 'Open the Contracts section from the main menu. You can filter by status: Active, Pending, Terminated, and more.',
                        'answer_ar' => 'افتح قسم العقود من القائمة الرئيسية. يمكنك التصفية حسب الحالة: فعّال، انتظار، منتهٍ، وغيرها.',
                        'sort_order' => 3,
                        'status' => 1,
                    ],
                ],
            ],
            [
                'category' => [
                    'name' => 'Delegation (Wakala)',
                    'name_ar' => 'التوكيل (وكالة)',
                    'sort_order' => 2,
                    'status' => 1,
                ],
                'faqs' => [
                    [
                        'question' => 'What is delegation (Wakala)?',
                        'question_ar' => 'ما هو التوكيل (الوكالة)؟',
                        'answer' => 'Delegation allows a property owner to authorize a lawyer or individual to manage their properties and create rental contracts on their behalf.',
                        'answer_ar' => 'التوكيل يسمح لمالك العقار بتفويض محامٍ أو شخص معتمد لإدارة عقاراته وإنشاء عقود الإيجار بالنيابة عنه.',
                        'sort_order' => 0,
                        'status' => 1,
                    ],
                    [
                        'question' => 'Can I assign the same property to multiple delegates?',
                        'question_ar' => 'هل يمكنني تعيين نفس العقار لعدة وكلاء؟',
                        'answer' => 'No. Each property can only be assigned to one delegate at a time. You must terminate the existing delegation before reassigning the property.',
                        'answer_ar' => 'لا. يمكن تعيين كل عقار لوكيل واحد فقط في وقت واحد. يجب إنهاء التوكيل الحالي قبل إعادة التعيين.',
                        'sort_order' => 1,
                        'status' => 1,
                    ],
                    [
                        'question' => 'How do I terminate a delegation?',
                        'question_ar' => 'كيف أنهي التوكيل؟',
                        'answer' => 'Go to Delegation Services, open the delegation, and tap "Terminate". The other party will receive a request and must accept for termination to complete.',
                        'answer_ar' => 'اذهب إلى خدمات التوكيل، افتح التوكيل، واضغط على "إنهاء". سيتلقى الطرف الآخر طلبًا ويجب أن يوافق لإتمام الإنهاء.',
                        'sort_order' => 2,
                        'status' => 1,
                    ],
                    [
                        'question' => 'Does the delegate need a bar number?',
                        'question_ar' => 'هل يحتاج الوكيل إلى رقم نقابة المحامين؟',
                        'answer' => 'Only if the delegate is a licensed lawyer. Individual delegates do not require a bar number.',
                        'answer_ar' => 'فقط إذا كان الوكيل محاميًا مرخصًا. الأفراد العاديون لا يحتاجون إلى رقم نقابة.',
                        'sort_order' => 3,
                        'status' => 1,
                    ],
                ],
            ],
            [
                'category' => [
                    'name' => 'Payments',
                    'name_ar' => 'المدفوعات',
                    'sort_order' => 3,
                    'status' => 1,
                ],
                'faqs' => [
                    [
                        'question' => 'How do I track payments?',
                        'question_ar' => 'كيف أتابع المدفوعات؟',
                        'answer' => 'Open the contract and navigate to the Payments section to see all due, paid, and overdue payments.',
                        'answer_ar' => 'افتح العقد وانتقل إلى قسم المدفوعات لعرض جميع المدفوعات المستحقة والمدفوعة والمتأخرة.',
                        'sort_order' => 0,
                        'status' => 1,
                    ],
                    [
                        'question' => 'Will I get notified about payments?',
                        'question_ar' => 'هل سأتلقى إشعارات حول المدفوعات؟',
                        'answer' => 'Yes. The system sends reminders 5 days before a payment is due and alerts you immediately when a payment is overdue or received.',
                        'answer_ar' => 'نعم. يرسل النظام تذكيرات قبل 5 أيام من موعد الدفع وينبّهك فورًا عند تأخر الدفع أو استلامه.',
                        'sort_order' => 1,
                        'status' => 1,
                    ],
                ],
            ],
            [
                'category' => [
                    'name' => 'Account & Verification',
                    'name_ar' => 'الحساب والتحقق',
                    'sort_order' => 4,
                    'status' => 1,
                ],
                'faqs' => [
                    [
                        'question' => 'How do I verify my identity?',
                        'question_ar' => 'كيف أتحقق من هويتي؟',
                        'answer' => 'Go to your profile and tap "Verify ID". Upload a photo of your national ID. Verification is required to create contracts.',
                        'answer_ar' => 'اذهب إلى ملفك الشخصي واضغط على "التحقق من الهوية". ارفع صورة هويتك الوطنية. التحقق مطلوب لإنشاء العقود.',
                        'sort_order' => 0,
                        'status' => 1,
                    ],
                    [
                        'question' => 'How do I change my phone number?',
                        'question_ar' => 'كيف أغيّر رقم هاتفي؟',
                        'answer' => 'Go to Settings > Change Phone Number. You will receive an OTP on your current number to confirm the change.',
                        'answer_ar' => 'اذهب إلى الإعدادات > تغيير رقم الهاتف. ستتلقى رمز OTP على رقمك الحالي لتأكيد التغيير.',
                        'sort_order' => 1,
                        'status' => 1,
                    ],
                    [
                        'question' => 'How do I reset my password?',
                        'question_ar' => 'كيف أعيد تعيين كلمة المرور؟',
                        'answer' => 'On the login screen tap "Forgot Password". Enter your phone number, verify the OTP, then set a new password.',
                        'answer_ar' => 'في شاشة تسجيل الدخول اضغط على "نسيت كلمة المرور". أدخل رقم هاتفك، تحقق من رمز OTP، ثم عيّن كلمة مرور جديدة.',
                        'sort_order' => 2,
                        'status' => 1,
                    ],
                ],
            ],
        ];

        $createdCategories = 0;
        $createdFaqs = 0;

        foreach ($data as $entry) {
            $cat = FaqCategory::firstOrCreate(
                ['name' => $entry['category']['name']],
                $entry['category']
            );

            if ($cat->wasRecentlyCreated) {
                $createdCategories++;
            }

            foreach ($entry['faqs'] as $faqData) {
                $faq = Faq::firstOrCreate(
                    [
                        'faq_category_id' => $cat->id,
                        'question' => $faqData['question'],
                    ],
                    array_merge($faqData, ['faq_category_id' => $cat->id])
                );

                if ($faq->wasRecentlyCreated) {
                    $createdFaqs++;
                }
            }
        }

        $this->command->info("FAQ seeded: {$createdCategories} categories, {$createdFaqs} questions created.");
    }
}
