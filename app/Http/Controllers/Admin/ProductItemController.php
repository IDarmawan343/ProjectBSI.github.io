<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use App\Models\ProductItem;
use Illuminate\Http\Request;

class ProductItemController extends Controller
{
    public function store(Request $request, ProductCategory $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:200',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $data['product_category_id'] = $category->id;
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', true);

        ProductItem::create($data);

        return redirect()->route('admin.products.index', [
            'scope' => $category->scope,
            'category' => $category->id,
        ])->with('success', 'Item berhasil ditambahkan.');
    }

    public function update(Request $request, ProductItem $item)
    {
        $data = $request->validate([
            'name' => 'required|string|max:200',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', false);

        $item->update($data);

        return redirect()->route('admin.products.index', [
            'scope' => $item->category->scope,
            'category' => $item->product_category_id,
        ])->with('success', 'Item berhasil diupdate.');
    }

    public function destroy(ProductItem $item)
    {
        $scope = $item->category->scope;
        $catId = $item->product_category_id;
        $item->delete();

        return redirect()->route('admin.products.index', [
            'scope' => $scope,
            'category' => $catId,
        ])->with('success', 'Item berhasil dihapus.');
    }
}
