<?php
namespace App\Services;

use App\Repositories\FavoriteRepository;

class FavoriteService
{
    protected $favoriteRepo;

    public function __construct(FavoriteRepository $favoriteRepo)
    {
        $this->favoriteRepo = $favoriteRepo;
    }

    public function addFavorite($userId, $productId)
    {
        $exists = $this->favoriteRepo->findByUserAndProduct($userId, $productId);

        if ($exists) {
            return ['status' => false, 'message' => 'Product already in favorites'];
        }

        $this->favoriteRepo->create([
            'user_id' => $userId,
            'product_id' => $productId,
        ]);

        return ['status' => true, 'message' => 'Product added to favorites'];
    }

    public function removeFavorite($favorite)
    {
        return $this->favoriteRepo->delete($favorite);
    }

    public function listFavorites($userId)
    {
        return $this->favoriteRepo->getAllForUser($userId);
    }
}
