<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Game;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Game $game)
    {
        // Validasi
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        /** @var User $user */
        $user = Auth::user();

        // Cek apakah user sudah mereview game ini
        if ($user->hasReviewed($game->id)) {
            return back()->with('error', 'You have already reviewed this game.');
        }

        // Buat review
        Review::create([
            'user_id' => $user->id,
            'game_id' => $game->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Review submitted successfully!');
    }

    public function update(Request $request, Review $review)
    {
        /** @var User $user */
        $user = Auth::user();

        // Authorization - hanya pemilik review yang bisa update
        if ($review->user_id !== $user->id) {
            abort(403);
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review->update($request->only(['rating', 'comment']));

        return back()->with('success', 'Review updated successfully!');
    }

    public function destroy(Review $review)
    {
        /** @var User $user */
        $user = Auth::user();

        // Authorization - hanya pemilik review atau admin yang bisa delete
        if ($review->user_id !== $user->id && !$user->isAdmin()) {
            abort(403);
        }

        $review->delete();

        return back()->with('success', 'Review deleted successfully!');
    }
}