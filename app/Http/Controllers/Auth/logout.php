<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class AuthController extends Controller
{
    // تسجيل الخروج
    public function logout(Request $request)
    {
        try {
            // حذف التوكن الحالي للمستخدم
            $request->user()->currentAccessToken()->delete();

            // أو إذا كنت تستخدم Personal Access Tokens وحذف جميع التوكنات
            // $request->user()->tokens()->delete();

            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل الخروج بنجاح'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تسجيل الخروج',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // إضافة دوال التسجيل وتسجيل الدخول وإعادة تعيين كلمة المرور هنا
}
