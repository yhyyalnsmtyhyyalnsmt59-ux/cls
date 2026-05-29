<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Landmark;
use App\Models\Events;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    // إضافة تقييم
    public function addRating(Request $request)
    {
        // 1. التحقق من صحة البيانات
        /*$request->validate([
            'rateable_type' => 'required|string|in:activity,landmark,Events',
            'rateable_id' => 'required|integer',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500'
        ]);*/

        // 2. تحديد المودل حسب النوع
        $model = $this->getModel($request->rateable_type);
        if (!$model) {
            return response()->json([
                'success' => false,
                'message' => 'نوع غير صالح'
            ], 400);
        }

        // 3. البحث عن الفعالية/المعلم
        $rateable = $model::find($request->rateable_id);
        if (!$rateable) {
            return response()->json([
                'success' => false,
                'message' => 'العنصر غير موجود'
            ], 404);
        }

        // 4. منع تكرار التقييم من نفس المستخدم
        $existingRating = Rating::where('rateable_type', get_class($rateable))
            ->where('rateable_id', $rateable->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingRating) {
            return response()->json([
                'success' => false,
                'message' => 'لقد قمت بتقييم هذا العنصر مسبقاً'
            ], 400);
        }

        // 5. إنشاء التقييم
        $rating = Rating::create([
            'rateable_id' => $rateable->id,
            'rateable_type' => get_class($rateable),
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        // 6. إرجاع الرد مع متوسط التقييم الجديد
        return response()->json([
            'success' => true,
            'message' => 'تم إضافة التقييم بنجاح',
            'data' => [
                'rating' => $rating,
                'average_rating' => round($rateable->ratings()->avg('rating'), 1),
                'total_ratings' => $rateable->ratings()->count()
            ]
        ]);
    }

    // جلب تقييمات عنصر معين
    public function getRatings(Request $request)
    {
        $request->validate([
            'rateable_type' => 'required|string|in:activity,landmark,event',
            'rateable_id' => 'required|integer'
        ]);

        $model = $this->getModel($request->rateable_type);
        $rateable = $model::find($request->rateable_id);

        if (!$rateable) {
            return response()->json([
                'success' => false,
                'message' => 'العنصر غير موجود'
            ], 404);
        }

        $ratings = $rateable->ratings()
            ->with('user')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => [
                'average_rating' => round($rateable->ratings()->avg('rating'), 1),
                'total_ratings' => $rateable->ratings()->count(),
                'ratings_distribution' => $this->getRatingDistribution($rateable),
                'reviews' => $ratings
            ]
        ]);
    }

    // تحديث التقييم
    public function updateRating(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500'
        ]);

        $rating = Rating::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$rating) {
            return response()->json([
                'success' => false,
                'message' => 'التقييم غير موجود أو لا تملك صلاحية تعديله'
            ], 404);
        }

        $rating->update([
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        $rateable = $rating->rateable;

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث التقييم بنجاح',
            'data' => [
                'rating' => $rating,
                'average_rating' => round($rateable->ratings()->avg('rating'), 1)
            ]
        ]);
    }

    // حذف التقييم
    public function deleteRating($id)
    {
        $rating = Rating::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$rating) {
            return response()->json([
                'success' => false,
                'message' => 'التقييم غير موجود أو لا تملك صلاحية حذفه'
            ], 404);
        }

        $rateable = $rating->rateable;
        $rating->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف التقييم بنجاح',
            'data' => [
                'average_rating' => round($rateable->ratings()->avg('rating'), 1),
                'total_ratings' => $rateable->ratings()->count()
            ]
        ]);
    }

    // دوال مساعدة
    private function getModel($type)
    {
        return match ($type) {
            'activity' => Activity::class,
            'landmark' => Landmark::class,
            'event' => Events::class,
            default => null,
        };
    }

    private function getRatingDistribution($rateable)
    {
        $distribution = [];
        for ($i = 1; $i <= 5; $i++) {
            $distribution[$i] = $rateable->ratings()->where('rating', $i)->count();
        }
        return $distribution;
    }
}
