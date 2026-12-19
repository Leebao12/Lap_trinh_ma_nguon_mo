<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TinTucRequest;
use App\Models\TinTuc;
use App\Models\DanhMuc;
use App\Models\HinhAnhTinTuc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TinTucAdminController extends Controller
{
    // Bài 07: Tìm kiếm và lọc nâng cao
    public function index(Request $request)
    {
        $q = TinTuc::query()->with('danhMuc');

        $q->when($request->filled('kw'),
            fn($x) => $x->where('tieude', 'like', "%{$request->kw}%"))

          ->when($request->filled('danhmuc_id'),
            fn($x) => $x->where('danhmuc_id', $request->danhmuc_id))

          ->when($request->filled('trang_thai'),
            fn($x) => $x->where('trang_thai', $request->trang_thai))

          ->when($request->filled('from'),
            fn($x) => $x->whereDate('ngaydang', '>=', $request->from))

          ->when($request->filled('to'),
            fn($x) => $x->whereDate('ngaydang', '<=', $request->to));

        if ($request->boolean('trash')) {
            $q->onlyTrashed();
        }

        $rows = $q->orderByDesc('id')
                  ->paginate(10)
                  ->withQueryString();

        $categories = DanhMuc::orderBy('ten')->get();

        return view('admin.tin.index', compact('rows', 'categories'));
    }

    // Hiển thị form thêm bài viết
    public function create()
    {
        $dm = DanhMuc::orderBy('ten')->get();

        return view('admin.tin.create', compact('dm'));
    }

    // Thêm bài viết
    public function store(TinTucRequest $request)
    {
        $data = $request->validated();

        unset($data['gallery'], $data['hinhanh_up']);

        // Bài 05: Tự động gán ngày đăng
        if (($data['trang_thai'] ?? '') === 'published'
            && empty($data['ngaydang'])) {

            $data['ngaydang'] = now()->toDateString();
        }

        // Upload ảnh đại diện
        if ($request->hasFile('hinhanh_up')) {

            $data['hinhanh_path'] = $request
                ->file('hinhanh_up')
                ->store('news', 'public');
        }

        // Bài 06: Tạo slug tự động
        $data['slug'] = $this->makeUniqueSlug($data['tieude']);

        // Gán kết quả tạo bài viết vào biến $tin
        $tin = TinTuc::create($data);

        // Gallery: Upload nhiều ảnh phụ
        if ($request->hasFile('gallery')) {

            foreach ($request->file('gallery') as $file) {

                if ($file->isValid()) {

                    $path = $file->store('news/gallery', 'public');

                    $tin->hinhAnhs()->create([
                        'duongdan' => $path
                    ]);
                }
            }
        }

        return redirect()->route('admin.tin.index')
            ->with('ok', 'Đã thêm bài viết');
    }

    // Hiển thị form chỉnh sửa
    public function edit(TinTuc $tin)
    {
        $dm = DanhMuc::orderBy('ten')->get();

        $tin->load('hinhAnhs');

        return view('admin.tin.edit', compact('tin', 'dm'));
    }

    // Cập nhật bài viết
    public function update(TinTucRequest $request, TinTuc $tin)
    {
        $data = $request->validated();

        unset($data['gallery'], $data['hinhanh_up']);

        // Bài 05: Tự động gán ngày đăng
        if (($data['trang_thai'] ?? '') === 'published'
            && empty($data['ngaydang'])) {

            $data['ngaydang'] = now()->toDateString();
        }

        // Cập nhật ảnh đại diện
        if ($request->hasFile('hinhanh_up')) {

            if ($tin->hinhanh_path) {
                Storage::disk('public')->delete($tin->hinhanh_path);
            }

            $data['hinhanh_path'] = $request
                ->file('hinhanh_up')
                ->store('news', 'public');
        }

        // Bài 06: Cập nhật slug
        $data['slug'] = $this->makeUniqueSlug(
            $data['tieude'],
            $tin->id
        );

        $tin->update($data);

        // Gallery: Thêm ảnh mới vào album
        if ($request->hasFile('gallery')) {

            foreach ($request->file('gallery') as $file) {

                if ($file->isValid()) {

                    $path = $file->store('news/gallery', 'public');

                    $tin->hinhAnhs()->create([
                        'duongdan' => $path
                    ]);
                }
            }
        }

        return redirect()->route('admin.tin.index')
            ->with('ok', 'Đã cập nhật bài viết');
    }

    // Xóa mềm
    public function destroy(TinTuc $tin)
    {
        $tin->delete();

        return back()->with('ok', 'Đã đưa bài viết vào thùng rác');
    }

    // Khôi phục bài viết
    public function restore($id)
    {
        $tin = TinTuc::withTrashed()->findOrFail($id);

        $tin->restore();

        return back()->with('ok', 'Đã khôi phục bài viết');
    }

    // Xóa vĩnh viễn bài viết
    public function forceDelete($id)
    {
        $tin = TinTuc::onlyTrashed()->findOrFail($id);

        // Xóa ảnh đại diện
        if ($tin->hinhanh_path) {
            Storage::disk('public')->delete($tin->hinhanh_path);
        }

        // Gallery: Xóa toàn bộ ảnh phụ
        foreach ($tin->hinhAnhs as $img) {

            Storage::disk('public')->delete($img->duongdan);
        }

        $tin->forceDelete();

        return back()->with('ok', 'Đã xóa vĩnh viễn bài viết');
    }

    // Gallery: Xóa một ảnh riêng lẻ
    public function deleteGalleryImage($id)
    {
        $img = HinhAnhTinTuc::findOrFail($id);

        Storage::disk('public')->delete($img->duongdan);

        $img->delete();

        return back()->with('ok', 'Đã xóa ảnh khỏi album');
    }

    // Bài 06: Tạo slug duy nhất
    private function makeUniqueSlug(
        string $title,
        ?int $ignoreId = null
    ): string {

        $slug = Str::slug($title) ?: Str::random(8);

        $original = $slug;

        $count = 2;

        while (
            TinTuc::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId,
                    fn($q) => $q->where('id', '<>', $ignoreId))
                ->exists()
        ) {
            $slug = "{$original}-{$count}";
            $count++;
        }

        return $slug;
    }
}