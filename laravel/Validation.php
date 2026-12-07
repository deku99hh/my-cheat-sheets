<?php

// ==================================================================================
// ==================================================================================
//                                      Validation
// ==================================================================================
// ==================================================================================

$validated = $request->validate([
    'title' => ['required', 'unique:posts', 'max:255'],
    'body' => ['required'],
]);
 

// If validation fails during a traditional HTTP request,
// a redirect response to the previous URL will be generated.
// If the incoming request is an XHR request, 
// a JSON response containing the validation error messages will be returned.


$validated = $request->validateWithBag('post', [
    'title' => ['required', 'unique:posts', 'max:255'],
    'body' => ['required'],
]);
// to name it so you can controll stuff with the same names
// good


// Rules will be validated in the order they are assigned.
// stop running validation rules on an attribute after the first validation failure.
// bail 
$request->validate([
    'title' => ['bail', 'required', 'unique:posts', 'max:255'],
    'body' => ['required'],
]);



// ==================================================================================
//                                 Nested Attributes
// ==================================================================================

// title: "hfgdf",
// author: {
//     name: "fgdfsd",
//     description: "fgdfsdfgdfsdfgdfsdfgdfsdfgdfsd"
// }

//  |
//  |
//  \/

$request->validate([
    'title' => ['required', 'unique:posts', 'max:255'],
    'author.name' => ['required'],
    'author.description' => ['required'],
]);




// On the other hand, 
// if your field name contains a literal period,
// you can explicitly prevent this from being interpreted as "dot" syntax by escaping the period with a backslash:
$request->validate([
    'title' => ['required', 'unique:posts', 'max:255'],
    'v1\.0' => ['required'],
]);


// ==================================================================================
//                         Customizing the Error Messages
// ==================================================================================

$validated = $request->validate([
    'message' => 'required|string|max:255'
], [
    'message.required' => 'Please write something to chirp!',
    'message.max' => 'Chirps must be 255 characters or less.',
]);

// * = Array
$validated = $request->validate([
    'items.*.product_id' => ['required', 'exists:products,id'],
    'items.*.quantity' => ['required', 'integer', 'min:1'],
]);



// ==================================================================================
// ==================================================================================
//                                 Form Request Validation
// ==================================================================================
// ==================================================================================

// php artisan make:request StorePostRequest

$validated = $request->validate([
    'title' => ['required', 'unique:posts', 'max:255'], // see that, we put it in [rules()] in the Form Request
    'body' => ['required'],                             // and this
]);
    //  |
    //  |
    //  \/
public function rules(): array
{
    return [
        'title' => ['required', 'unique:posts', 'max:255'],
        'body' => ['required'],
    ];
}


// and now its: 
public function store(StorePostRequest $request): RedirectResponse{};
// insted of:
public function store(Request $request){};




// and now its:
$validated = $request->validated();
// insted of:
$validated = $request->validate([
    'title' => ['required', 'unique:posts', 'max:255'],
    'body' => ['required'],
]);

// and you have that
// only() except() merge()
$userData = $request->safe()->only(['name', 'email']);
$otherData = $request->safe()->except(['name', 'email']);
$data = $request->safe()->merge(['user_id' => auth()->id()]);
// all of thim returns [Array]

//If validation fails, 
// a redirect response will be generated to send the user back to their previous location. 
// The errors will also be flashed to the [session] so they are available for display. 



// ==================================================================================
//                                  function after()
// ==================================================================================

// [rule()] makes sure that stuff is num or char or from an array 
// unique, max:255, required , etc......
// [after()] makes sure that stuff is logical

// the [rule] makes sure that my phone num is num
// [after()] makes sure that my phone num is realy a number

// the [rule] makes sure that the mony i want to transport is num
// [after()] makes sure that i have the mony needed and i and hin exist


public function after(): array
{
    return [
        function (Validator $validator) {
            // إذا فشلت القواعد الأساسية، لا داعي لإكمال هذا الفحص
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            // 2. الآن نجلب الكوبون بأمان لأننا متأكدون أنه موجود في قاعدة البيانات
            $coupon = Coupon::where('code', $this->coupon_code)->first();

            // نفحص منطق البيزنس المعقد
            if ($this->order_total < $coupon->minimum_spend) {
                $validator->errors()->add(
                    'coupon_code',
                    "هذا الكوبون يتطلب أن يكون إجمالي الطلب {$coupon->minimum_spend} جنيه على الأقل."
                );
            }
        }
    ];
}
// الخلاصة: rules() تحمي التطبيق من البيانات الفاسدة، بينما after() تحمي التطبيق من العمليات غير المنطقية.



// As noted, the array returned by the after method may also contain invokable classes.
// [__invoke] 

public function after(): array
{
    return [
        new ValidateUserStatus,     // [__invoke] 
        new ValidateShippingTime,   // [__invoke] 
        function (Validator $validator) {
            //
        }
    ];
}



// By adding the [StopOnFirstFailure] attribute to your request class, 
// you may inform the validator that it should stop validating all attributes once a single validation failure has occurred:

use Illuminate\Foundation\Http\Attributes\StopOnFirstFailure;

// with
#[StopOnFirstFailure]  // at the top or the cass


use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
// is goated
// with
#[FailOnUnknownFields]
// (Validation Error) إذا أرسل المستخدم أي حقول زائدة غير موجودة في مصفوفة rules().


// ==================================================================================
//                           Customizing the Redirect Location
// ==================================================================================
use Illuminate\Foundation\Http\Attributes\RedirectTo;
// Redirect if failed
#[RedirectTo('/dashboard')]
// or
#[RedirectToRoute('dashboard')]     // name



// ==================================================================================
//                                Customizing the Error Bag
// ==================================================================================
use Illuminate\Foundation\Http\Attributes\ErrorBag;
#[ErrorBag('login')]


// ==================================================================================
//                                      authorize()
// ==================================================================================

// the defult is [false]

public function authorize(): bool
{
    $comment = Comment::find($this->route('comment'));
 
    return $comment && $this->user()->can('update', $comment);
}


// ==================================================================================
//                         Customizing the Error Messages
//                                        2
// ==================================================================================


public function messages(): array
{
    return [
        'title.required' => 'A title is required',
        'body.required' => 'A message is required',
    ];
}


// ==================================================================================
//                                  :attribute
// ==================================================================================

public function attributes(): array
{
    return [
        'email' => 'email address',
    ];
}

// بدل الاسم اللي في الhtml
// عشان الايرور بيطلع بالاسم ده



// ==================================================================================
//                              prepareForValidation 
// ==================================================================================

// If you need to prepare or sanitize any data from the request before you apply your validation rules, 
// you may use the prepareForValidation method:

protected function prepareForValidation(): void
{
    $this->merge([
        'slug' => Str::slug($this->slug),
    ]);
}



// ==================================================================================
//                               passedValidation 
// ==================================================================================

// Likewise, if you need to normalize any request data after validation is complete, 
// you may use the passedValidation method:


protected function passedValidation(): void
{
    $this->replace(['name' => 'Taylor']);
}


// ==================================================================================
//                                  LARAVEL VALIDATION RULES
// ==================================================================================

$url = "https://laravel.com/php/docs/validation#available-validation-rules";

/*
    1. قواعد الإلزام والوجود (Presence & Required Rules)
    --------------------------------------------------------------------------------
    required: you can't let it empty (الحقل مطلوب ولا يمكن تركه فارغاً أو null).
    required_if:field,value: الحقل مطلوب فقط إذا كان حقل آخر يساوي قيمة معينة.
    required_if_accepted:field: الحقل مطلوب إذا تم قبول حقل آخر (مثل مربع موافقة).
    required_if_declined:field: الحقل مطلوب إذا تم رفض حقل آخر.
    required_unless:field,value: الحقل مطلوب دائماً ما لم يساوِ حقل آخر قيمة معينة.
    required_with:foo,bar: الحقل مطلوب إذا كان أي من الحقول المذكورة موجوداً وغير فارغ.
    required_with_all:foo,bar: الحقل مطلوب فقط إذا كانت جميع الحقول المذكورة موجودة.
    required_without:foo,bar: الحقل مطلوب إذا كان أي من الحقول المذكورة مفقوداً أو فارغاً.
    required_without_all:foo,bar: الحقل مطلوب فقط إذا كانت جميع الحقول المذكورة مفقودة.
    required_array_keys:foo,bar: يجب أن تحتوي المصفوفة على المفاتيح المحددة.
    filled: إذا كان الحقل موجوداً في الطلب، فلا يجب أن يكون فارغاً.
    present: يجب أن يكون الحقل موجوداً في الطلب، حتى لو كانت قيمته فارغة.
    present_if:field,value: يجب أن يكون الحقل موجوداً إذا ساوى حقل آخر قيمة معينة.
    present_unless:field,value: يجب أن يكون الحقل موجوداً ما لم يساوِ حقل آخر قيمة معينة.
    present_with:foo,bar: يجب أن يكون الحقل موجوداً إذا وجد أي من الحقول المذكورة.
    present_with_all:foo,bar: يجب أن يكون الحقل موجوداً إذا وجدت كل الحقول المذكورة.
    nullable: يُسمح بأن تكون قيمة الحقل فارغة (null).
    sometimes: يتم التحقق من الحقل فقط إذا كان موجوداً في بيانات الطلب.

    2. قواعد المنع والاستبعاد (Prohibited & Exclude Rules)
    --------------------------------------------------------------------------------
    prohibited: يجب أن يكون الحقل فارغاً أو غير موجود تماماً في الطلب.
    prohibited_if:field,value: يُمنع إرسال الحقل إذا كان حقل آخر يساوي قيمة معينة.
    prohibited_if_accepted:field: يُمنع إرسال الحقل إذا تم قبول حقل آخر.
    prohibited_if_declined:field: يُمنع إرسال الحقل إذا تم رفض حقل آخر.
    prohibited_unless:field,value: يُمنع إرسال الحقل ما لم يساوِ حقل آخر قيمة معينة.
    prohibits:foo,bar: إذا كان هذا الحقل موجوداً، يُمنع وجود الحقول المذكورة الأخرى.
    exclude: يتم استبعاد الحقل تماماً من البيانات المُرجعة بعد التحقق.
    exclude_if:field,value: يتم استبعاد الحقل إذا ساوى حقل آخر قيمة معينة.
    exclude_unless:field,value: يتم استبعاد الحقل ما لم يساوِ حقل آخر قيمة معينة.
    exclude_with:field: يتم استبعاد الحقل إذا كان الحقل الآخر موجوداً.
    exclude_without:field: يتم استبعاد الحقل إذا كان الحقل الآخر غير موجود.

    3. قواعد الموافقة والرفض (Acceptance & Boolean Rules)
    --------------------------------------------------------------------------------
    accepted: يجب أن تكون القيمة "yes" أو "on" أو 1 أو true (مفيد لشروط الاستخدام).
    accepted_if:field,value: يجب قبول الحقل إذا ساوى حقل آخر قيمة معينة.
    declined: يجب أن تكون القيمة "no" أو "off" أو 0 أو false.
    declined_if:field,value: يجب رفض الحقل إذا ساوى حقل آخر قيمة معينة.
    boolean: يجب أن تكون القيمة قابلة للتحويل إلى قيمة منطقية (true, false, 1, 0).

    4. قواعد النصوص (String Rules)
    --------------------------------------------------------------------------------
    string: يجب أن يكون الحقل نصاً (string).
    alpha: يجب أن يحتوي النص على حروف أبجدية فقط.
    alpha_dash: يقبل حروفاً وأرقاماً وشرطات (-) وشرطات سفلية (_).
    alpha_num: يقبل حروفاً وأرقاماً فقط.
    ascii: يجب أن يحتوي النص على رموز ASCII فقط (7-bit).
    lowercase: يجب أن تكون جميع حروف النص صغيرة (lowercase).
    uppercase: يجب أن تكون جميع حروف النص كبيرة (uppercase).
    starts_with:foo,bar: يجب أن يبدأ النص بإحدى القيم المحددة.
    doesnt_start_with:foo,bar: يجب ألا يبدأ النص بأي من القيم المحددة.
    ends_with:foo,bar: يجب أن ينتهي النص بإحدى القيم المحددة.
    doesnt_end_with:foo,bar: يجب ألا ينتهي النص بأي من القيم المحددة.
    regex:pattern: يجب أن يطابق النص التعبير النمطي (Regular Expression) المحدد.
    not_regex:pattern: يجب ألا يطابق النص التعبير النمطي المحدد.

    5. قواعد الأرقام والحجم (Numeric & Size Rules)
    --------------------------------------------------------------------------------
    numeric: يجب أن يكون الحقل رقماً (صحيحاً أو عشرياً).
    integer: يجب أن يكون الحقل عدداً صحيحاً (integer).
    decimal:min,max: يجب أن يكون رقماً عشرياً بعدد خانات عشرية محدد.
    digits:value: يجب أن يكون رقماً بطول خانات يساوي القيمة المحددة بالضبط.
    digits_between:min,max: يجب أن يكون طول خانات الرقم محصوراً بين الحد الأدنى والأقصى.
    min:value: الحد الأدنى (لطول النص، قيمة الرقم، عدد عناصر المصفوفة، أو حجم الملف).
    max:value: الحد الأقصى (لطول النص، قيمة الرقم، عدد عناصر المصفوفة، أو حجم الملف).
    between:min,max: القيمة أو الطول محصور بين الحد الأدنى والأقصى.
    size:value: الطول أو الحجم يساوي القيمة المحددة بالضبط.
    gt:field: القيمة يجب أن تكون أكبر من قيمة حقل آخر (Greater Than).
    gte:field: القيمة يجب أن تكون أكبر من أو تساوي قيمة حقل آخر.
    lt:field: القيمة يجب أن تكون أصغر من قيمة حقل آخر (Less Than).
    lte:field: القيمة يجب أن تكون أصغر من أو تساوي قيمة حقل آخر.
    multiple_of:value: يجب أن يكون الرقم من مضاعفات القيمة المحددة.
    min_digits:value: الحد الأدنى لعدد الخانات الرقمية.
    max_digits:value: الحد الأقصى لعدد الخانات الرقمية.

    6. قواعد التواريخ والوقت (Date & Time Rules)
    --------------------------------------------------------------------------------
    date: يجب أن يكون تاريخاً صالحاً (تقبله دالة strtotime في PHP).
    date_equals:date: يجب أن يساوي التاريخ المحدد بالضبط.
    date_format:format: يجب أن يطابق التاريخ صيغة معينة (مثل Y-m-d).
    after:date: يجب أن يكون التاريخ بعد تاريخ محدد (أو بعد حقل تاريخ آخر).
    after_or_equal:date: يجب أن يكون التاريخ بعد أو يساوي تاريخاً محدداً.
    before:date: يجب أن يكون التاريخ قبل تاريخ محدد.
    before_or_equal:date: يجب أن يكون التاريخ قبل أو يساوي تاريخاً محدداً.
    timezone: يجب أن يكون معرف منطقة زمنية صالحاً (مثل Africa/Cairo).

    7. قواعد الملفات والصور (Files & Images Rules)
    --------------------------------------------------------------------------------
    file: يجب أن يكون الحقل ملفاً تم رفعه بنجاح.
    image: يجب أن يكون الملف صورة (jpg, jpeg, png, bmp, gif, svg, webp).
    mimes:foo,bar: يجب أن يطابق امتداد الملف أحد الأنواع المحددة (مثل pdf,docx).
    mimetypes:text/plain: يجب أن يطابق نوع MIME الفعلي للملف القيمة المحددة.
    extensions:jpg,png: يجب أن ينتهي اسم الملف بأحد الامتدادات المحددة.
    dimensions: التحقق من أبعاد الصورة (min_width, max_height, ratio, إلخ).

    8. قواعد المصفوفات والقوائم (Arrays & Lists Rules)
    --------------------------------------------------------------------------------
    array: يجب أن يكون الحقل مصفوفة PHP (array).
    list: يجب أن تكون المصفوفة مرتبة بمفاتيح رقمية متسلسلة تبدأ من 0.
    distinct: عند التحقق من مصفوفة، يجب ألا تحتوي على قيم مكررة.
    in:foo,bar: يجب أن تكون قيمة الحقل ضمن قائمة القيم المحددة.
    not_in:foo,bar: يجب ألا تكون قيمة الحقل ضمن قائمة القيم المحددة.
    in_array:anotherfield.*: يجب أن توجد قيمة الحقل داخل مصفوفة حقل آخر.
    contains:foo,bar: يجب أن تحتوي المصفوفة على جميع القيم المحددة.
    doesnt_contain:foo,bar: يجب ألا تحتوي المصفوفة على أي من القيم المحددة.

    9. قواعد قاعدة البيانات (Database Rules)
    --------------------------------------------------------------------------------
    unique:table,column: يجب ألا تكون القيمة موجودة مسبقاً في العمود والجدول المحددين.
    exists:table,column: يجب أن تكون القيمة موجودة بالفعل في العمود والجدول المحددين.

    10. قواعد التنسيقات والشبكات (Formats & Network Rules)
    --------------------------------------------------------------------------------
    email: يجب أن يكون عنوان بريد إلكتروني صالح التنسيق.
    url: يجب أن يكون رابط URL صالحاً.
    active_url: يجب أن يكون رابطاً يحتوي على سجل DNS نشط (A أو AAAA).
    ip: يجب أن يكون عنوان IP صالحاً (IPv4 أو IPv6).
    ipv4: يجب أن يكون عنوان IPv4 صالحاً.
    ipv6: يجب أن يكون عنوان IPv6 صالحاً.
    mac_address: يجب أن يكون عنوان MAC صالحاً.
    json: يجب أن يكون النص بصيغة JSON صالحة.
    uuid: يجب أن يكون معرف UUID صالحاً.
    ulid: يجب أن يكون معرف ULID صالحاً.
    hex_color: يجب أن يكون كود لون سداسي عشري صالحاً (مثل #FFFFFF).

    11. قواعد المقارنة وكلمات المرور والأدوات (Comparison, Passwords & Utilities)
    --------------------------------------------------------------------------------
    confirmed: يجب وجود حقل مطابق له ينتهي بـ _confirmation (مثل password_confirmation).
    same:field: يجب أن تتطابق قيمة الحقل مع قيمة حقل آخر محدد.
    different:field: يجب أن تختلف قيمة الحقل عن قيمة حقل آخر محدد.
    current_password: يجب أن تطابق القيمة كلمة المرور الحالية للمستخدم المسجل.
    password: للتحقق من قوة كلمة المرور (الطول، الحروف الكبيرة/الصغيرة، الأرقام، الرموز).
    enum:EnumClass: يجب أن تطابق القيمة إحدى حالات PHP Enum المحددة.
    bail: إيقاف التحقق لباقي القواعد في نفس الحقل بمجرد فشل أول قاعدة.
    ================================================================================
*/



// ==================================================================================
//                                          RULES
// ==================================================================================

use Illuminate\Validation\Rule;

$request->validate([
    'email' => ['required', 'email', Rule::unique('users')->ignore($this->user()->id)],
]);












