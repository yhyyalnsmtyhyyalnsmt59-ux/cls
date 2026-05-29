<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Landmark;
use App\Models\Category;
use App\Models\Events;
class HomeController extends Controller
{
public function home(){
    $data = [];
    $data['landmarks'] = Landmark::with('images')->take(10)->get();
    $data['categories'] = Category::take(10)->get();
    $data['events'] = Events::take(10)->get();
    return $data;
}
public function list_events(){
    $data = [];
    $data['events'] = Events::all();
    return $data;
}
public function land_marks_by_category(Request $request)
{
    // التحقق من وجود category_id وإجباريتها
    if (!$request->has('category_id')) {
        return response()->json([
            'success' => false,
            'message' => 'category_id مطلوب ويجب إرساله'
        ], 400);
    }

    $categoryId = $request->category_id;

    $data = [];
    $data['landmarks'] = Landmark::with('images')
        ->where('category_id', $categoryId)
        ->get();

    return $data;
}
public function landmark_details(Request $request){
   if (!$request->has('id')) {
        return response()->json([
            'success' => false,
            'message' => 'id مطلوب ويجب إرساله'
        ], 400);
    }
    $data = [];
    $data['landmarks'] = Landmark::with('images')->where('id', $request->id)->get();

    return $data;
}
}


