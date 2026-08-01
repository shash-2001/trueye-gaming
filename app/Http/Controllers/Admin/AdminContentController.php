<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Review;
use Illuminate\Http\Request;

class AdminContentController extends Controller
{
    public function index()
    {
        return view('admin.content', [
            'faqs' => Faq::query()->orderBy('sort_order')->get(),
            'reviews' => Review::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function storeFaq(Request $request)
    {
        Faq::query()->create($this->faqData($request));

        return back()->with('saved', true);
    }

    public function updateFaq(Request $request, Faq $faq)
    {
        $faq->update($this->faqData($request));

        return back()->with('saved', true);
    }

    public function destroyFaq(Faq $faq)
    {
        $faq->delete();

        return back()->with('saved', true);
    }

    private function faqData(Request $request): array
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:300'],
            'answer' => ['required', 'string', 'max:1000'],
            'sort_order' => ['required', 'integer'],
            'is_active' => ['nullable'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    public function storeReview(Request $request)
    {
        Review::query()->create($this->reviewData($request));

        return back()->with('saved', true);
    }

    public function updateReview(Request $request, Review $review)
    {
        $review->update($this->reviewData($request));

        return back()->with('saved', true);
    }

    public function destroyReview(Review $review)
    {
        $review->delete();

        return back()->with('saved', true);
    }

    private function reviewData(Request $request): array
    {
        $data = $request->validate([
            'reviewer_name' => ['required', 'string', 'max:120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review_text' => ['required', 'string', 'max:1000'],
            'sort_order' => ['required', 'integer'],
            'is_active' => ['nullable'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
