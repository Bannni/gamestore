<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::where('user_id', Auth::id())->with('game')->get();
        return view('wishlist.index', compact('wishlists'));
    }

    public function store($gameId)
    {
        $game = Game::findOrFail($gameId);

        // Cek apakah game sudah ada di wishlist
        $existingWishlist = Wishlist::where('user_id', Auth::id())
                                   ->where('game_id', $gameId)
                                   ->first();

        if ($existingWishlist) {
            return redirect()->back()->with('error', 'Game sudah ada di wishlist.');
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'game_id' => $gameId
        ]);

        return redirect()->back()->with('success', 'Game berhasil ditambahkan ke wishlist!');
    }

    public function destroy($gameId)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())
                           ->where('game_id', $gameId)
                           ->first();

        if ($wishlist) {
            $wishlist->delete();
            return redirect()->back()->with('success', 'Game berhasil dihapus dari wishlist!');
        }

        return redirect()->back()->with('error', 'Game tidak ditemukan di wishlist.');
    }
}