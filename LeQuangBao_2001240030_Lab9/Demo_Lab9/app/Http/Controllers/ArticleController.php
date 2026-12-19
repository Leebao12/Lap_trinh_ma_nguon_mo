<?php

namespace App\Http\Controllers;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\StoreArticleRequest;
use Illuminate\Http\Request;
use App\Models\Article;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Rules\NoForbiddenWords;

class ArticleController extends Controller
{
    use AuthorizesRequests;
    /** 
     * Display a listing of the resource. 
     */
   public function index()
    {
        $articles = Article::with('user')->latest()->get();

        return view('articles.index', compact('articles'));
    }
    /** 
     * Show the form for creating a new resource. 
     */
    public function create()
    {
        $this->authorize('create', Article::class);
        return view('articles.create');
    }
    /** 
     * Store a newly created resource in storage. 
     */
    public function store(StoreArticleRequest $request)
    {
        $this->authorize('create', Article::class);

        $data = $request->validated();

        // Tự động gán ID của tài khoản đang đăng nhập làm tác giả bài viết
        $data['user_id'] = $request->user()->id;

        // Xử lý upload ảnh (nếu người dùng có chọn tệp)
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles', 'public');
            $data['image_path'] = $path;
        }

        Article::create($data);

        return redirect()->route('articles.index')
            ->with('success', 'Tạo bài viết thành công');
    }
    /** 
     * Display the specified resource. 
     */
    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }
    /** 
     * Show the form for editing the specified resource. 
     */
    public function edit(Article $article)
    {
        $this->authorize('update', $article);

        return view('articles.edit', compact('article'));
    }
    /** 
     * Update the specified resource in storage. 
     */
    public function update(Request $request, Article $article)
    {
        // 1. Kiểm tra quyền tác giả thông qua Policy
        $this->authorize('update', $article);

        // 2. Validate dữ liệu
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('articles', 'title')->ignore($article->id),
                new NoForbiddenWords
            ],
            'body' => ['required', 'string', 'min:10'],
            'image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $data = $validated;

        // 3. Xử lý ảnh: nếu có upload ảnh mới thì xóa ảnh cũ trên disk public
        if ($request->hasFile('image')) {
            if (!empty($article->image_path) && Storage::disk('public')->exists($article->image_path)) {
                Storage::disk('public')->delete($article->image_path);
            }

            $data['image_path'] = $request->file('image')->store('articles', 'public');
        }

        // 4. Cập nhật bài viết
        $article->update($data);

        return redirect()->route('articles.index')
            ->with('success', "Cập nhật bài viết #{$article->id} thành công.");
    }
    /** 
     * Remove the specified resource from storage. 
     */
    public function destroy(Article $article)
    {
        // Kiểm tra quyền xóa bài viết
        $this->authorize('delete', $article);

        // Xóa ảnh đính kèm khỏi thư mục lưu trữ (nếu có)
        if (!empty($article->image_path) && Storage::disk('public')->exists($article->image_path)) {
            Storage::disk('public')->delete($article->image_path);
        }

        // Xóa bài viết khỏi cơ sở dữ liệu
        $article->delete();

        return redirect()->route('articles.index')
            ->with('success', "Đã xoá bài viết thành công.");
    }
}
