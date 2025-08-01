<?php

namespace App\Repositories\Interfaces;

use App\Models\Product;

interface ProductRepositoryInterface
{
    public function getAll();

    public function getById($id);

    public function getByIdWithRelations($id);

    public function getFormExtras();

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);

    public function attachColorSize(Product $product, array $variation);

    public function syncColorSizes(Product $product, array $variations);

    public function addImage(Product $product, string $path);

    public function getWithReviews($id);

}
