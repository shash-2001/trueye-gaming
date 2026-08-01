@extends('layouts.admin')

@section('title', 'FAQs & Reviews')

@section('content')
<h1 class="font-display font-bold text-white text-2xl uppercase mb-6">FAQs &amp; Reviews</h1>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
    {{-- FAQs --}}
    <div>
        <h2 class="font-display font-semibold text-white text-lg uppercase mb-4">FAQs</h2>
        <div class="space-y-3 mb-6">
            @foreach ($faqs as $faq)
                <form method="POST" action="{{ route('admin.content.faq.update', $faq) }}" class="gaming-card p-4 space-y-2">
                    @csrf
                    @method('PUT')
                    <input name="question" value="{{ $faq->question }}" class="gaming-input py-2 text-sm font-semibold" required>
                    <textarea name="answer" rows="2" class="gaming-input py-2 text-sm resize-none" required>{{ $faq->answer }}</textarea>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <input name="sort_order" type="number" value="{{ $faq->sort_order }}" class="gaming-input py-1.5 text-sm w-16">
                            <label class="flex items-center gap-2 text-xs text-white/60">
                                <input type="checkbox" name="is_active" value="1" @checked($faq->is_active) class="accent-[#00AEEF] w-4 h-4"> Visible
                            </label>
                        </div>
                        <div>
                            <button type="submit" class="text-xs text-[#00AEEF] hover:text-white uppercase tracking-wider mr-3">Save</button>
                            <button type="submit" form="delete-faq-{{ $faq->id }}" class="text-xs text-red-400/60 hover:text-red-400 uppercase tracking-wider" onclick="return confirm('Delete this FAQ?')">Delete</button>
                        </div>
                    </div>
                </form>
                <form id="delete-faq-{{ $faq->id }}" method="POST" action="{{ route('admin.content.faq.destroy', $faq) }}" class="hidden">@csrf @method('DELETE')</form>
            @endforeach
        </div>

        <form method="POST" action="{{ route('admin.content.faq.store') }}" class="gaming-card p-4 space-y-2">
            @csrf
            <p class="text-xs text-white/40 uppercase tracking-wider mb-1">Add FAQ</p>
            <input name="question" placeholder="Question" class="gaming-input py-2 text-sm" required>
            <textarea name="answer" rows="2" placeholder="Answer" class="gaming-input py-2 text-sm resize-none" required></textarea>
            <input type="hidden" name="sort_order" value="{{ $faqs->max('sort_order') + 1 }}">
            <input type="hidden" name="is_active" value="1">
            <button type="submit" class="btn-primary text-sm px-5 py-2">Add</button>
        </form>
    </div>

    {{-- Reviews --}}
    <div>
        <h2 class="font-display font-semibold text-white text-lg uppercase mb-4">Reviews</h2>
        <div class="space-y-3 mb-6">
            @foreach ($reviews as $review)
                <form method="POST" action="{{ route('admin.content.review.update', $review) }}" class="gaming-card p-4 space-y-2">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-[1fr_5rem] gap-2">
                        <input name="reviewer_name" value="{{ $review->reviewer_name }}" class="gaming-input py-2 text-sm font-semibold" required>
                        <input name="rating" type="number" min="1" max="5" value="{{ $review->rating }}" class="gaming-input py-2 text-sm" required>
                    </div>
                    <textarea name="review_text" rows="2" class="gaming-input py-2 text-sm resize-none" required>{{ $review->review_text }}</textarea>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <input name="sort_order" type="number" value="{{ $review->sort_order }}" class="gaming-input py-1.5 text-sm w-16">
                            <label class="flex items-center gap-2 text-xs text-white/60">
                                <input type="checkbox" name="is_active" value="1" @checked($review->is_active) class="accent-[#00AEEF] w-4 h-4"> Visible
                            </label>
                        </div>
                        <div>
                            <button type="submit" class="text-xs text-[#00AEEF] hover:text-white uppercase tracking-wider mr-3">Save</button>
                            <button type="submit" form="delete-review-{{ $review->id }}" class="text-xs text-red-400/60 hover:text-red-400 uppercase tracking-wider" onclick="return confirm('Delete this review?')">Delete</button>
                        </div>
                    </div>
                </form>
                <form id="delete-review-{{ $review->id }}" method="POST" action="{{ route('admin.content.review.destroy', $review) }}" class="hidden">@csrf @method('DELETE')</form>
            @endforeach
        </div>

        <form method="POST" action="{{ route('admin.content.review.store') }}" class="gaming-card p-4 space-y-2">
            @csrf
            <p class="text-xs text-white/40 uppercase tracking-wider mb-1">Add Review</p>
            <div class="grid grid-cols-[1fr_5rem] gap-2">
                <input name="reviewer_name" placeholder="Reviewer name" class="gaming-input py-2 text-sm" required>
                <input name="rating" type="number" min="1" max="5" value="5" class="gaming-input py-2 text-sm" required>
            </div>
            <textarea name="review_text" rows="2" placeholder="Review text" class="gaming-input py-2 text-sm resize-none" required></textarea>
            <input type="hidden" name="sort_order" value="{{ $reviews->max('sort_order') + 1 }}">
            <input type="hidden" name="is_active" value="1">
            <button type="submit" class="btn-primary text-sm px-5 py-2">Add</button>
        </form>
    </div>
</div>
@endsection
