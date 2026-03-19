<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class SanPhamController extends Controller
{
    public function index(Request $request)
    {
        $categoryId = $request->integer('category_id');
        $editId = $request->integer('edit');

        $danhMuc = Category::query()->orderBy('name')->get();

        $query = Product::query()
            ->with('category')
            ->orderByDesc('id');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $sanPham = $query->paginate(10)->withQueryString();

        $dangSua = null;
        if ($editId) {
            $dangSua = Product::query()->find($editId);
        }

        return view('san_pham', [
            'danhMuc' => $danhMuc,
            'sanPham' => $sanPham,
            'categoryId' => $categoryId,
            'dangSua' => $dangSua,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
        ]);

        Product::create($data);

        return redirect()->route('sanpham.index')->with('success', 'Đã thêm sản phẩm.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
        ]);

        $product->update($data);

        return redirect()->route('sanpham.index')->with('success', 'Đã cập nhật sản phẩm.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('sanpham.index')->with('success', 'Đã xóa sản phẩm.');
    }
}

