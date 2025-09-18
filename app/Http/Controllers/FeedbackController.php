<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function store(Request $request, $productId)
    {
        Feedback::create([
            'user_id' => auth()->id(),
            'product_id' => $productId,
            'comment' => $request->comment,
            'rating' => $request->rating,
        ]);

        return redirect()->back()->with('success', 'Feedback berhasil dikirim');
    }
}
