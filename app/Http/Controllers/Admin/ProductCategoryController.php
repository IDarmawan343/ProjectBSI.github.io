<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductCategoryController extends Controller
{
    public function index(Request $request)
    {
        $scope = $request->get('scope', 'individual'); // default
        if (!in_array($scope, ['individual','business'])) $scope = 'individual';

        $categories = ProductCategory::with(['items' => function($q){
                $q->orderBy('sort_order');
            }])
            ->where('scope', $scope)
            ->orderBy('sort_order')
            ->get();

        $activeId = (int) $request->get('category');
        $activeCategory = $activeId
            ? $categories->firstWhere('id', $activeId)
            : $categories->first();

        return view('admin.products.index', compact('scope','categories','activeCategory'));
    }

    public function create(Request $request)
    {
        $scope = $request->get('scope', 'individual');
        if (!in_array($scope, ['individual','business'])) $scope = 'individual';

        return view('admin.products.create', compact('scope'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'scope' => 'required|in:individual,business',
            'title' => 'required|string|max:150',
            'desc'  => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable|boolean',
        ]);

        $data['slug'] = Str::slug($data['title']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', true);

        ProductCategory::create($data);

        return redirect()->route('admin.products.index', ['scope' => $data['scope']])
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(ProductCategory $category)
    {
        return view('admin.products.edit', compact('category'));
    }

    public function update(Request $request, ProductCategory $category)
    {
        $data = $request->validate([
            'scope' => 'required|in:individual,business',
            'title' => 'required|string|max:150',
            'desc'  => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable|boolean',
        ]);

        $data['slug'] = Str::slug($data['title']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', false);

        $category->update($data);

        return redirect()->route('admin.products.index', [
                'scope' => $data['scope'],
                'category' => $category->id,
            ])->with('success', 'Kategori berhasil diupdate.');
    }

    public function destroy(ProductCategory $category)
    {
        $scope = $category->scope;
        $category->delete();

        return redirect()->route('admin.products.index', ['scope' => $scope])
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
