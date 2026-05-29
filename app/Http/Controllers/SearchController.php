<?php
// app/Http/Controllers/Api/SearchController.php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Landmark;
use App\Models\Category;
use App\Models\Events;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function globalSearch(Request $request)
    {
        $searchTerm = $request->get('keyword');
        $results = [];

        // بحث في الفعاليات
        $Landmark = Landmark::where('name_ar', 'LIKE', "%{$searchTerm}%")
            ->orWhere('name_en', 'LIKE', "%{$searchTerm}%")
            ->limit(5)
            ->get();
        $results['Landmark'] = $Landmark;

        // بحث في الأقسام
        $categories = Category::where('name_ar', 'LIKE', "%{$searchTerm}%")
            ->orWhere('name_en', 'LIKE', "%{$searchTerm}%")
            ->limit(5)
            ->get();
        $results['categories'] = $categories;

        // بحث في الاحداث
        $Events= Events::where('name_ar', 'LIKE', "%{$searchTerm}%")
            ->orWhere('name_en', 'LIKE', "%{$searchTerm}%")
            ->limit(5)
            ->get();
        $results['Events'] = $Events;




        return response()->json([
            'success' => true,
            'data' => $results,
            'query' => $searchTerm
        ]);


    }
}
