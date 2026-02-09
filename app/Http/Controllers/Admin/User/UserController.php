<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'sort' => 'nullable|string|in:asc,desc',
            'paginate' => 'nullable|integer|min:1',
            'role_id' => 'nullable|integer|exists:roles,id',
            'verified' => 'nullable|string|in:null,id,unverified',
        ]);
    
        $query = User::query();
    
        if ($request->name) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->name}%")
                  ->orWhere('name_ar', 'like', "%{$request->name}%")
                  ->orWhere('national_id', 'like', "%{$request->name}%")
                  ->orWhere('phone_number', 'like', "%{$request->name}%");
            });
        }
    
        if ($request->role_id) {
            $query->where('role_id', $request->role_id);
        }
    
        if ($request->verified && $request->verified !== 'null') {
           if ($request->verified === 'id') {
                $query->whereNotNull('id_verified_at');
            } elseif ($request->verified === 'unverified') {
                $query->where(function ($q) {
                    $q->whereNull('id_verified_at');
                });
            } 
        }
    
        $sort = $request->sort ?? 'desc';
        $query->orderBy('created_at', $sort);
    
        $paginate = $request->paginate ?? 10;
        $users = $query->paginate($paginate);
    
        $stats = [
            'total' => User::count(),
            'verified_phone' => User::whereNotNull('phone_number_verified_at')->count(),
            'verified_id' => User::whereNotNull('id_verified_at')->count(),
            'unverified' => User::whereNull('phone_number_verified_at')->whereNull('id_verified_at')->count(),
        ];
    
        $roles = Role::all();
    
        return view('admin.user.index', compact('users', 'request', 'stats', 'roles'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
