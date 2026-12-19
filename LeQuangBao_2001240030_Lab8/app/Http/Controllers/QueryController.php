<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Student;

class QueryController extends Controller
{
    public function index()
    {
        // Câu 1: Sản phẩm có giá > 100000
        $products = Product::where('price', '>', 100000)->get();

        // Câu 2: Đếm số sản phẩm mỗi danh mục
        $categories = Category::withCount('products')->get();

        // Câu 3: Đếm số môn học mỗi sinh viên
        $students = Student::withCount('courses')->get();

        return view('queries.index', compact(
            'products',
            'categories',
            'students'
        ));
    }
}