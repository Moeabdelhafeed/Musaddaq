<?php

namespace App\Http\Controllers\Admin\Faq;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search'       => 'nullable|string|max:255',
            'category_id'  => 'nullable|integer|exists:faq_categories,id',
            'status'       => 'nullable|string|in:null,active,inactive',
            'sort'         => 'nullable|string|in:asc,desc',
            'paginate'     => 'nullable|integer|min:1',
        ]);

        $query = Faq::with('category')->orderBy('sort_order');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('question', 'like', '%' . $request->search . '%')
                  ->orWhere('question_ar', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category_id')) {
            $query->where('faq_category_id', $request->category_id);
        }

        if ($request->status && $request->status !== 'null') {
            $query->where('status', $request->status === 'active' ? 1 : 0);
        }

        $sort = $request->sort ?? 'asc';
        $query->orderBy('created_at', $sort);

        $paginate = $request->paginate ?? 10;
        $faqs = $query->paginate($paginate)->appends($request->all());

        $categories = FaqCategory::orderBy('sort_order')->get();
        $stats = Faq::all();

        return view('admin.faq.index', compact('faqs', 'categories', 'stats', 'request'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'faq_category_id' => 'required|integer|exists:faq_categories,id',
            'question'        => 'required|string',
            'question_ar'     => 'required|string',
            'answer'          => 'required|string',
            'answer_ar'       => 'required|string',
            'sort_order'      => 'nullable|integer|min:0',
            'status'          => 'required|boolean',
        ]);

        Faq::create([
            'faq_category_id' => $request->faq_category_id,
            'question'        => $request->question,
            'question_ar'     => $request->question_ar,
            'answer'          => $request->answer,
            'answer_ar'       => $request->answer_ar,
            'sort_order'      => $request->sort_order ?? 0,
            'status'          => $request->status,
        ]);

        return redirect()->route('admin.faqs.index', $request->only('search', 'category_id', 'status', 'sort', 'paginate'))
            ->with('success', __('admin.faq_created_successfully'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'faq_category_id' => 'required|integer|exists:faq_categories,id',
            'question'        => 'required|string',
            'question_ar'     => 'required|string',
            'answer'          => 'required|string',
            'answer_ar'       => 'required|string',
            'sort_order'      => 'nullable|integer|min:0',
            'status'          => 'required|boolean',
        ]);

        $faq = Faq::findOrFail($id);
        $faq->update([
            'faq_category_id' => $request->faq_category_id,
            'question'        => $request->question,
            'question_ar'     => $request->question_ar,
            'answer'          => $request->answer,
            'answer_ar'       => $request->answer_ar,
            'sort_order'      => $request->sort_order ?? 0,
            'status'          => $request->status,
        ]);

        return redirect()->route('admin.faqs.index', $request->only('search', 'category_id', 'status', 'sort', 'paginate'))
            ->with('success', __('admin.faq_updated_successfully'));
    }

    public function destroy(Request $request, $id)
    {
        Faq::findOrFail($id)->delete();

        return redirect()->route('admin.faqs.index', $request->only('search', 'category_id', 'status', 'sort', 'paginate'))
            ->with('success', __('admin.faq_deleted_successfully'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'name_ar'    => 'required|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'status'     => 'required|boolean',
        ]);

        FaqCategory::create([
            'name'       => $request->name,
            'name_ar'    => $request->name_ar,
            'sort_order' => $request->sort_order ?? 0,
            'status'     => $request->status,
        ]);

        return redirect()->route('admin.faqs.index')
            ->with('success', __('admin.category_created_successfully'));
    }

    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'name_ar'    => 'required|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'status'     => 'required|boolean',
        ]);

        $category = FaqCategory::findOrFail($id);
        $category->update([
            'name'       => $request->name,
            'name_ar'    => $request->name_ar,
            'sort_order' => $request->sort_order ?? 0,
            'status'     => $request->status,
        ]);

        return redirect()->route('admin.faqs.index')
            ->with('success', __('admin.category_updated_successfully'));
    }

    public function destroyCategory(Request $request, $id)
    {
        FaqCategory::findOrFail($id)->delete();

        return redirect()->route('admin.faqs.index')
            ->with('success', __('admin.category_deleted_successfully'));
    }
}
