<?php
namespace App\Repositories;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;

class CategoryRepository implements CategoryRepositoryInterface {
    public function all() {
        $categories = Category::with(['products' => function($query) {
            $query->select('id', 'name', 'category_id')
                  ->with(['images' => function($q) {
                      $q->select('id', 'product_id', 'url');
                  }]);
        }])->get(['id', 'name']);
        return $categories;
    }

    public function find($id) {
        return Category::findOrFail($id);
    }

    public function create(array $data) {
        return Category::create($data);
    }

    public function update($id, array $data) {
        $category = Category::findOrFail($id);
        $category->update($data);
        return $category;
    }

    public function delete($id) {
        Category::destroy($id);
    }
}
