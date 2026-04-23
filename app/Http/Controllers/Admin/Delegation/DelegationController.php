<?php

namespace App\Http\Controllers\Admin\Delegation;

use App\Http\Controllers\Controller;
use App\Models\Delegation;
use Illuminate\Http\Request;

class DelegationController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'status' => 'nullable|string|in:pending,active,suspended,terminating,terminated,declined',
            'delegate_type' => 'nullable|string|in:lawyer,individual',
            'sort' => 'nullable|string|in:asc,desc',
            'paginate' => 'nullable|integer|min:1',
        ]);

        $query = Delegation::query();

        if ($request->title) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('owner', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->title . '%')
                        ->orWhere('name_ar', 'like', '%' . $request->title . '%')
                        ->orWhere('phone_number', 'like', '%' . $request->title . '%')
                        ->orWhere('national_id', 'like', '%' . $request->title . '%');
                })
                ->orWhereHas('delegate', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->title . '%')
                        ->orWhere('name_ar', 'like', '%' . $request->title . '%')
                        ->orWhere('phone_number', 'like', '%' . $request->title . '%')
                        ->orWhere('national_id', 'like', '%' . $request->title . '%');
                })
                ->orWhere('bar_number', 'like', '%' . $request->title . '%');
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->delegate_type) {
            $query->where('delegate_type', $request->delegate_type);
        }

        $sort = $request->sort ?? 'desc';
        $query->orderBy('created_at', $sort);

        $paginate = $request->paginate ?? 10;
        $delegations = $query->paginate($paginate);

        $stats = Delegation::all();

        return view('admin.delegations.index', compact('delegations', 'request', 'stats'));
    }

    public function show(string $id)
    {
        $delegation = Delegation::with('clauses', 'contracts', 'terminate', 'terminatedByUser')
            ->findOrFail($id);

        return view('admin.delegations.show', compact('delegation'));
    }
}
