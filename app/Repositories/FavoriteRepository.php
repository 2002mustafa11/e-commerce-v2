<?php
namespace App\Repositories;

use App\Models\Favorite;

class FavoriteRepository
{
    public function findByUserAndProduct($userId, $productId)
    {
        return Favorite::where('user_id', $userId)
                       ->where('product_id', $productId)
                       ->first();
    }

    public function create($data)
    {
        return Favorite::create($data);
    }

    public function delete(Favorite $favorite)
    {
        return $favorite->delete();
    }

    public function getAllForUser($userId)
    {
        return Favorite::with('product')->where('user_id', $userId)->get();
    }
}
