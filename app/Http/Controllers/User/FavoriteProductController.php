<?php

namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;

use App\Models\Favorite;
use App\Http\Requests\StoreFavoriteProductRequest;
use App\Http\Requests\UpdateFavoriteProductRequest;

use App\Services\FavoriteService;

class FavoriteProductController extends Controller
{
    protected $favoriteService;

    public function __construct(FavoriteService $favoriteService)
    {
        $this->favoriteService = $favoriteService;
    }

    public function index()
    {
        $favorites = $this->favoriteService->listFavorites(auth()->id());
        return view('store.Wishlist', compact('favorites'));
    }

    public function store(StoreFavoriteProductRequest $request)
    {
        $result = $this->favoriteService->addFavorite(auth()->id(), $request->product_id);
        
        if ($request->wantsJson()) {
            return response()->json([
                'status' => $result['status'],
                'message' => $result['message'],
                // 'is_favorite' => $this->favoriteService->isFavorite(auth()->id(), $request->product_id),
                // 'favorites_count' => $this->favoriteService->getFavoritesCount(auth()->id())
            ]);
        }
    
        return redirect()->back()->with(
            $result['status'] ? 'success' : 'warning',
            $result['message']
        );
    }

    public function destroy(Favorite $favoriteProduct)
    {
        if ($favoriteProduct->user_id !== auth()->id()) {
            abort(403);
        }

        $this->favoriteService->removeFavorite($favoriteProduct);

        return redirect()->back()->with('success', 'Product removed from favorites');
    }
}
