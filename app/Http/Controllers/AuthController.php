<?php
// app/Http/Controllers/AuthController.php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;
class AuthController extends Controller
{
    /**
     * دالة التسجيل (Register)
     */
    public function register(Request $request)
    {
        try {
            // التحقق من صحة البيانات مع رسائل مخصصة
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
            ], [
                // رسائل الخطأ المخصصة
                'name.required' => 'اسم المستخدم مطلوب',
                'name.max' => 'اسم المستخدم لا يتجاوز 255 حرف',
                'email.required' => 'البريد الإلكتروني مطلوب',
                'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
                'email.unique' => 'البريد الإلكتروني مسجل بالفعل',
                'password.required' => 'كلمة المرور مطلوبة',
                'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
                'password.confirmed' => 'تأكيد كلمة المرور غير متطابق',
            ]);

            // إنشاء المستخدم
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            // إنشاء توكن للمستخدم الجديد
            $token = $user->createToken('auth_token')->plainTextToken;

            // إرجاع الرد بنجاح
            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل المستخدم بنجاح',
                'data' => [
                    'user' => $user,
                    'token' => $token,
                    'token_type' => 'Bearer',
                ]
            ], 201);

        } catch (ValidationException $e) {
            // التعامل مع أخطاء التحقق من صحة البيانات
            return response()->json([
                'success' => false,
                'message' => 'فشل التحقق من البيانات',
                'errors' => $e->errors(),
                'error_type' => 'validation_error'
            ], 422);

        } catch (QueryException $e) {
            // التعامل مع أخطاء قاعدة البيانات
            return response()->json([
                'success' => false,
                'message' => 'خطأ في قاعدة البيانات',
                'error' => 'حدث خطأ أثناء حفظ البيانات. يرجى المحاولة مرة أخرى.',
                'error_type' => 'database_error'
            ], 500);

        } catch (\Exception $e) {
            // التعامل مع أي أخطاء أخرى
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ غير متوقع',
                'error' => $e->getMessage(),
                'error_type' => 'general_error'
            ], 500);
        }
    }

// دالة تسجيل الدخول (معدلة)
    public function login(Request $request)
    {
        try {
            // التحقق من صحة بيانات الدخول
            $credentials = $request->validate([
                'email' => 'required|email|max:255',
                'password' => 'required|string|min:8',
            ], [
                // رسائل الخطأ المخصصة
                'email.required' => 'البريد الإلكتروني مطلوب',
                'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
                'email.max' => 'البريد الإلكتروني لا يتجاوز 255 حرف',
                'password.required' => 'كلمة المرور مطلوبة',
                'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
            ]);

            // محاولة تسجيل الدخول
            if (!Auth::attempt($credentials)) {
                return response()->json([
                    'success' => false,
                    'message' => 'بيانات الدخول غير صحيحة',
                    'error_type' => 'authentication_error',
                    'errors' => [
                        'email' => ['البريد الإلكتروني أو كلمة المرور غير صحيحة'],
                    ]
                ], 401);
            }

            // جلب المستخدم
            $user = Auth::user();

            // التحقق من حالة المستخدم (اختياري - إذا كان لديك عمود active)
            if (property_exists($user, 'is_active') && $user->is_active == 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'الحساب غير نشط. يرجى التواصل مع الدعم الفني',
                    'error_type' => 'account_inactive'
                ], 403);
            }

            // حذف التوكنات القديمة (اختياري - للحفاظ على توكن واحد فقط)
            // $user->tokens()->delete();

            // إنشاء توكن جديد للمستخدم
            $token = $user->createToken('auth_token_' . $user->id)->plainTextToken;

            // إرجاع الرد بنجاح
            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل الدخول بنجاح',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'email_verified_at' => $user->email_verified_at,
                        'created_at' => $user->created_at,
                        'updated_at' => $user->updated_at,
                    ],
                    'token' => $token,
                    'token_type' => 'Bearer',
                ]
            ], 200);

        } catch (ValidationException $e) {
            // أخطاء التحقق من البيانات
            return response()->json([
                'success' => false,
                'message' => 'فشل التحقق من البيانات',
                'errors' => $e->errors(),
                'error_type' => 'validation_error'
            ], 422);

        } catch (\Exception $e) {
            // أي خطأ آخر غير متوقع
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء محاولة تسجيل الدخول',
                'error' => config('app.debug') ? $e->getMessage() : 'يرجى المحاولة مرة أخرى لاحقاً',
                'error_type' => 'general_error'
            ], 500);
        }
    }

    /**
     * دالة تسجيل الخروج (Logout)
     */
    public function logout(Request $request)
    {
        // حذف التوكن الحالي (الذي تم استخدامه في الطلب)
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
