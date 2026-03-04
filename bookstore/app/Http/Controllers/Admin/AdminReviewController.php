<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AdminReviewController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Review::with('user', 'product');

            return DataTables::eloquent($query)
                ->addColumn('product', fn (Review $review) => $review->product->title ?? '—')
                ->addColumn('customer', fn (Review $review) => $review->user->name ?? '—')
                ->addColumn('actions', function (Review $review) {
                    return view('admin.reviews.partials.actions', compact('review'))->render();
                })
                ->rawColumns(['actions'])
                ->toJson();
        }

        return view('admin.reviews.index');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()->back()->with('success', 'Review deleted.');
    }
}

