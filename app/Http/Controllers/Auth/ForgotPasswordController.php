<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    /**
     * إرسال كود التحقق لإعادة تعيين كلمة المرور
     */
    public function sendResetCode(Request $request)
    {
        try {
            // التحقق من صحة البريد الإلكتروني
            $request->validate([
                'email' => 'required|email|exists:users,email'
            ], [
                'email.required' => 'البريد الإلكتروني مطلوب',
                'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
                'email.exists' => 'لا يوجد حساب مرتبط بهذا البريد الإلكتروني'
            ]);

            // إنشاء كود تحقق عشوائي مكون من 6 أرقام
            $resetCode = rand(100000, 999999);

            // حفظ الكود في جدول password_reset_tokens
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $request->email],
                [
                    'email' => $request->email,
                    'token' => bcrypt($resetCode), // تشفير الكود للأمان
                    'created_at' => Carbon::now()
                ]
            );

            // إرسال الكود عبر البريد الإلكتروني
            $this->sendResetCodeEmail($request->email, $resetCode);

            Log::info('Reset code sent successfully', ['email' => $request->email]);

            return response()->json([
                'success' => true,
                'message' => 'تم إرسال كود التحقق إلى بريدك الإلكتروني',
                'data' => [
                    'email' => $request->email,
                    // للاختبار فقط - في الإنتاج قم بإزالة هذا السطر
                    'debug_code' => config('app.debug') ? $resetCode : null
                ]
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل التحقق من البيانات',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Send reset code error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إرسال كود التحقق',
                'error' => config('app.debug') ? $e->getMessage() : 'يرجى المحاولة مرة أخرى لاحقاً'
            ], 500);
        }
    }

    /**
     * التحقق من صحة الكود
     */
    public function verifyResetCode(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email|exists:users,email',
                'code' => 'required|string|size:6'
            ], [
                'code.required' => 'كود التحقق مطلوب',
                'code.size' => 'الكود يجب أن يكون 6 أرقام'
            ]);

            // البحث عن سجل إعادة التعيين
            $resetRecord = DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->first();

            if (!$resetRecord) {
                return response()->json([
                    'success' => false,
                    'message' => 'لم يتم طلب إعادة تعيين كلمة المرور لهذا البريد',
                    'error_type' => 'invalid_request'
                ], 404);
            }

            // التحقق من صلاحية الكود (مثلاً ساعة واحدة)
            $createdAt = Carbon::parse($resetRecord->created_at);
            if ($createdAt->diffInMinutes(Carbon::now()) > 60) {
                return response()->json([
                    'success' => false,
                    'message' => 'انتهت صلاحية الكود. يرجى طلب كود جديد',
                    'error_type' => 'code_expired'
                ], 410);
            }

            // التحقق من صحة الكود
            if (!\Hash::check($request->code, $resetRecord->token)) {
                return response()->json([
                    'success' => false,
                    'message' => 'الكود غير صحيح',
                    'error_type' => 'invalid_code'
                ], 422);
            }

            // إنشاء token مؤقت للسماح بتغيير كلمة المرور
            $tempToken = Str::random(60);

            // حفظ token مؤقت (يمكنك تخزينه في session أو cache)
            cache(["reset_token_{$request->email}" => $tempToken, 'expires_at' => Carbon::now()->addMinutes(30)]);

            return response()->json([
                'success' => true,
                'message' => 'تم التحقق من الكود بنجاح',
                'data' => [
                    'email' => $request->email,
                    'reset_token' => $tempToken,
                    'expires_in' => 1800 // 30 دقيقة بالثواني
                ]
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل التحقق من البيانات',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Verify code error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء التحقق من الكود',
                'error' => config('app.debug') ? $e->getMessage() : 'يرجى المحاولة مرة أخرى'
            ], 500);
        }
    }

    /**
     * إعادة تعيين كلمة المرور باستخدام الكود
     */
    public function resetPassword(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email|exists:users,email',
                'reset_token' => 'required|string',
                'password' => 'required|string|min:8|confirmed'
            ], [
                'password.required' => 'كلمة المرور الجديدة مطلوبة',
                'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
                'password.confirmed' => 'تأكيد كلمة المرور غير متطابق'
            ]);

            // التحقق من صحة reset_token
            $cachedToken = cache("reset_token_{$request->email}");

            if (!$cachedToken || $cachedToken !== $request->reset_token) {
                return response()->json([
                    'success' => false,
                    'message' => 'رمز إعادة التعيين غير صالح أو منتهي الصلاحية',
                    'error_type' => 'invalid_token'
                ], 401);
            }

            // تحديث كلمة المرور
            $user = User::where('email', $request->email)->first();
            $user->password = bcrypt($request->password);
            $user->save();

            // حذف سجل إعادة التعيين
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            // حذف الكود المؤقت من cache
            cache()->forget("reset_token_{$request->email}");

            // اختياري: حذف جميع توكنات المستخدم (تسجيل الخروج من جميع الأجهزة)
            $user->tokens()->delete();

            Log::info('Password reset successfully', ['email' => $request->email]);

            return response()->json([
                'success' => true,
                'message' => 'تم تغيير كلمة المرور بنجاح. يمكنك تسجيل الدخول الآن'
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل التحقق من البيانات',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Reset password error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تغيير كلمة المرور',
                'error' => config('app.debug') ? $e->getMessage() : 'يرجى المحاولة مرة أخرى'
            ], 500);
        }
    }

    /**
     * إعادة إرسال الكود
     */
    public function resendResetCode(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email|exists:users,email'
            ]);

            // التحقق من وجود طلب سابق
            $resetRecord = DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->first();

            if ($resetRecord) {
                $createdAt = Carbon::parse($resetRecord->created_at);
                $minutesDiff = $createdAt->diffInMinutes(Carbon::now());

                // منع إعادة الإرسال قبل دقيقة واحدة
                if ($minutesDiff < 1) {
                    return response()->json([
                        'success' => false,
                        'message' => 'يرجى الانتظار دقيقة قبل طلب كود جديد',
                        'wait_seconds' => 60 - ($minutesDiff * 60)
                    ], 429);
                }
            }

            // إنشاء كود جديد
            $resetCode = rand(100000, 999999);

            // تحديث الكود
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $request->email],
                [
                    'email' => $request->email,
                    'token' => bcrypt($resetCode),
                    'created_at' => Carbon::now()
                ]
            );

            // إرسال الكود
            $this->sendResetCodeEmail($request->email, $resetCode);

            return response()->json([
                'success' => true,
                'message' => 'تم إعادة إرسال كود التحقق',
                'data' => [
                    'debug_code' => config('app.debug') ? $resetCode : null
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إعادة إرسال الكود'
            ], 500);
        }
    }

    /**
     * إرسال كود التحقق عبر البريد الإلكتروني
     */
    private function sendResetCodeEmail($email, $code)
    {
        // طريقة 1: استخدام Blade template
        Mail::send('emails.reset-code', ['code' => $code, 'email' => $email], function($message) use ($email) {
            $message->to($email);
            $message->subject('كود إعادة تعيين كلمة المرور');
        });

        // طريقة 2: بديل بدون Blade (إذا لم يكن لديك template)
        /*
        Mail::raw("كود إعادة تعيين كلمة المرور الخاص بك هو: {$code}\n\nهذا الكود صالح لمدة 60 دقيقة.", function($message) use ($email) {
            $message->to($email);
            $message->subject('كود إعادة تعيين كلمة المرور');
        });
        */
    }
}
