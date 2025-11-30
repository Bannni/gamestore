<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    // Method untuk halaman store (public) - TAMPILKAN SEMUA GAME
    public function home()
    {
        $games = Game::all();
        $wishlists = collect(); // Default empty collection
        
        if (Auth::check()) {
            $wishlists = Wishlist::where('user_id', Auth::id())->get();
        }
        
        return view('games.store', compact('games', 'wishlists'));
    }

    // Method untuk admin manage games - LIST GAME UNTUK ADMIN
    public function index()
{
    /** @var \App\Models\User $user */
    $user = Auth::user();
    
    if (!$user->isAdmin()) {
        abort(403, 'Unauthorized access.');
    }
    
    $games = Game::latest()->get();
    
    // Ganti sementara dengan view yang simple
    return view('games.index', compact('games'));
}

    // Method untuk show detail game
    public function show(Game $game)
    {
        $wishlisted = false;
        
        if (Auth::check()) {
            $wishlisted = Wishlist::where('user_id', Auth::id())
                                ->where('game_id', $game->id)
                                ->exists();
        }

        // Load reviews dengan user data
        $game->load('reviews.user');
        
        return view('games.show', compact('game', 'wishlisted'));
    }

    // Method untuk form create game
    public function create()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
        return view('games.create');
    }

    // Method untuk STORE game baru
    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
        // Validasi - GANTI STOCK MENJADI DEVELOPER
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'genre' => 'required|string|max:255',
            'developer' => 'required|string|max:255', // DEVELOPER BUKAN STOCK
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Handle image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $imagePath = $image->storeAs('games', $imageName, 'public');
                $validated['image'] = $imagePath;
            }

            Game::create($validated);

            return redirect()->route('games.index')
                ->with('success', 'Game created successfully!');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to create game: ' . $e->getMessage())
                        ->withInput();
        }
    }

    // Method untuk form edit game
    public function edit(Game $game)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
        return view('games.edit', compact('game'));
    }

    // Method untuk UPDATE game
    public function update(Request $request, Game $game)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
        // Validasi - GANTI STOCK MENJADI DEVELOPER
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'genre' => 'required|string|max:255',
            'developer' => 'required|string|max:255', // DEVELOPER BUKAN STOCK
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Hapus image lama jika ada
            if ($game->image) {
                Storage::disk('public')->delete($game->image);
            }
            
            $imagePath = $request->file('image')->store('games', 'public');
            $validated['image'] = $imagePath;
        }

        try {
            $game->update($validated);

            return redirect()->route('games.index')
                ->with('success', 'Game updated successfully!');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update game: ' . $e->getMessage())
                        ->withInput();
        }
    }

    // Method untuk DELETE game
    public function destroy(Game $game)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
        try {
            // Hapus image jika ada
            if ($game->image) {
                Storage::disk('public')->delete($game->image);
            }
            
            // Hapus reviews terkait
            if (method_exists($game, 'reviews')) {
                $game->reviews()->delete();
            }
            
            // Hapus wishlist terkait
            if (method_exists($game, 'wishlists')) {
                $game->wishlists()->delete();
            }
            
            // Hapus game
            $game->delete();
            
            return redirect()->route('games.index')
                ->with('success', 'Game deleted successfully!');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete game: ' . $e->getMessage());
        }
    }
}