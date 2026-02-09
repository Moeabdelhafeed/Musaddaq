<?php

namespace App\Http\Controllers\Admin\Request;

use App\Http\Controllers\Controller;
use App\Models\Requests;
use Illuminate\Http\Request as HttpRequest;

class RequestController extends Controller
{
    /**
     * Display a listing of the certificate requests.
     */
    public function index(HttpRequest $request)
    {
        $request->validate([
            'billing_no' => 'nullable|string|max:255',
            'service_type' => 'nullable|string|max:255',
            'status' => 'nullable|string|in:unpaid,paid,expired',
            'user_name' => 'nullable|string|max:255',
            'search' => 'nullable|string|max:255',
            'sort' => 'nullable|string|in:asc,desc',
            'paginate' => 'nullable|integer|min:1',
        ]);

        $query = Requests::with(['user', 'certificate', 'contractCertificate']);

        // Universal search
        if ($request->search) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('billing_no', 'like', "%{$searchTerm}%")
                  ->orWhere('bill_no', 'like', "%{$searchTerm}%")
                  ->orWhere('service_type', 'like', "%{$searchTerm}%")
                  ->orWhere('joebpps_trx', 'like', "%{$searchTerm}%")
                  ->orWhere('bank_trx_id', 'like', "%{$searchTerm}%")
                  ->orWhere('id', 'like', "%{$searchTerm}%")
                  ->orWhereHas('user', function ($userQuery) use ($searchTerm) {
                      $userQuery->where('name', 'like', "%{$searchTerm}%")
                               ->orWhere('name_ar', 'like', "%{$searchTerm}%")
                               ->orWhere('phone_number', 'like', "%{$searchTerm}%")
                               ->orWhere('national_id', 'like', "%{$searchTerm}%");
                  });
            });
        } else {
            // Individual filters only if no universal search
            if ($request->billing_no) {
                $query->where('billing_no', 'like', "%{$request->billing_no}%");
            }

            if ($request->service_type) {
                $query->where('service_type', 'like', "%{$request->service_type}%");
            }

            if ($request->status) {
                $query->where('status', $request->status);
            }

            if ($request->user_name) {
                $query->whereHas('user', function ($q) use ($request) {
                    $q->where('name', 'like', "%{$request->user_name}%")
                      ->orWhere('name_ar', 'like', "%{$request->user_name}%")
                      ->orWhere('phone_number', 'like', "%{$request->user_name}%");
                });
            }
        }

        $sort = $request->sort ?? 'desc';
        $query->orderBy('created_at', $sort);

        $paginate = $request->paginate ?? 15;
        $requests = $query->paginate($paginate);

        $stats = [
            'total' => Requests::count(),
            'unpaid' => Requests::where('status', 'unpaid')->count(),
            'paid' => Requests::where('status', 'paid')->count(),
            'expired' => Requests::where('status', 'expired')->count(),
            'with_certificate' => Requests::whereHas('certificate')->count(),
        ];

        return view('admin.requests.index', compact('requests', 'request', 'stats'));
    }
}