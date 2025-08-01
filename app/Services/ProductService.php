<?php

namespace App\Services;

use App\Repositories\ProductRepository;
use Illuminate\Support\Facades\DB;

use App\Models\Brand;
use App\Models\Category;

class ProductService
{
    protected $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function getAll()
    {
        // dd($this->productRepository->getAll()[0]->final_price);
        return $products = $this->productRepository->getAll();
    }


    public function getHomepageData()
    {
        $topRated = $this->productRepository->getTopRated();
        $promotions = $this->productRepository->getWithActivePromotions();

        $categories = Category::select(['id', 'name'])->get();

        $categories->load(['products' => function($query) {
            $query->select('id', 'name', 'category_id', 'slug', 'price')
                  ->with([
                      'images:id,product_id,url',
                      'activePromotion:id,type,value'
                  ])
                  ->orderByDesc('created_at');
        }]);


        return [
            'categories' => $categories,
            // 'brands' => Brand::all(),
            'topRated' => $topRated,
            'promotions' => $promotions,
        ];
    }
    public function filter($filters){
        return $this->productRepository->filter($filters);
    }

    public function getById($id)
    {
        // dd($this->productRepository->getById($id));
        return $this->productRepository->getById($id);
    }

    public function getByIdWithRelations($id)
    {
        $product = $this->productRepository->getByIdWithRelations($id);
        // $product->final_price = match ($product->activePromotion[0]->type) {
        //     'percentage' => $product->price - ($product->price * ($product->activePromotion[0]->value / 100)),
        //     'fixed'     => max(0, $product->price - $product->activePromotion[0]->value),
        //     default     => $product->price,
        // };
        return $product;
    }

    public function getFormExtras()
    {
        return $this->productRepository->getFormExtras(); // categories, brands, colors, sizes
    }

    public function createWithDetails(array $data)
    {
        return DB::transaction(function () use ($data) {
            $product = $this->productRepository->create($data);

            // Attach color-size variations
            if (!empty($data['variations'])) {
                foreach ($data['variations'] as $variation) {
                    $this->productRepository->attachColorSize($product, $variation);
                }
            }

            // Upload images
            if (!empty($data['images'])) {
                foreach ($data['images'] as $image) {
                    $path = $image->store('products', 'public');
                    $this->productRepository->addImage($product, $path);
                }
            }

            // Attach promotions if provided
            if (!empty($data['promotion_ids']) && is_array($data['promotion_ids'])) {
                $product->promotions()->sync($data['promotion_ids']);
            }

            return $product;
        });
    }

    public function updateWithDetails($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $product = $this->productRepository->update($id, $data);

            // Update color-size variations
            $this->productRepository->syncColorSizes($product, $data['variations'] ?? []);

            // Add new images
            if (!empty($data['images'])) {
                foreach ($data['images'] as $image) {
                    $path = $image->store('products', 'public');
                    $this->productRepository->addImage($product, $path);
                }
            }

            // Sync or detach promotions
            if (!empty($data['promotion_ids']) && is_array($data['promotion_ids'])) {
                $product->promotions()->sync($data['promotion_ids']);
            } else {
                $product->promotions()->detach();
            }

            return $product;
        });
    }


    public function delete($id)
    {
        return $this->productRepository->delete($id);
    }

    public function getWithReviews($id)
    {
        return $this->productRepository->getWithReviews($id);
    }

    // public function getWithPromotionsOnly()
    // {
    //     return $this->productRepository->getProductsWithActivePromotions();
    // }
}
