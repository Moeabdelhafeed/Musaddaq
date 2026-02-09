<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ApiResponse;
use App\Helpers\SendSMS;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
  public function login(Request $request)
  {
    $request->validate([
      'phone_number' => 'required|string|max:255',
      'password' => 'required|string|max:255',
    ]);

    $user = User::where('phone_number', $request->phone_number)->first();

    if (!$user) {
      return redirect()->route('login')->with('error', __('admin.user_not_found'));
    }

    if ($user->role->name !== 'admin') {
      return redirect()->route('login')->with('error', __('admin.user_not_admin'));
    }
    
    if (!Hash::check($request->password, $user->password)) {
      return redirect()->route('login')->with('error', __('admin.invalid_credentials'));
    }
    Auth::login($user, true);

    return redirect()->route('admin.dashboard')->with('success', __('admin.login_successful'));
    
  }

  public function showLoginForm()
  {
    return view('admin.auth.login');
  }

  public function dashboard()
  {

    
    // Payment Status Analytics
    $totalPayments = \App\Models\Payment::count();
    $paidPayments = \App\Models\Payment::where('status', 'paid')->count();
    $pendingPayments = \App\Models\Payment::where('status', 'pending')->count();
    $overduePayments = \App\Models\Payment::where('status', 'overdue')->count();

    // Contract Analytics
    $totalContracts = \App\Models\Contract::count();
    $activeContracts = \App\Models\Contract::where('status', 'active')->count();
    $expiredContracts = \App\Models\Contract::where('status', 'expired')->count();
    $terminatedContracts = \App\Models\Contract::where('status', 'terminated')->count();

    // Recent Contracts (last 30 days)
    $recentContracts = \App\Models\Contract::with(['owner', 'tenant', 'governorate'])
        ->latest()
        ->take(5)
        ->get();

    // User Analytics
    $totalUsers = \App\Models\User::count();
    $verifiedUsers = \App\Models\User::whereNotNull('phone_number_verified_at')->count();
    $idVerifiedUsers = \App\Models\User::whereNotNull('id_verified_at')->count();

    // Recent Users (last 30 days)
    $recentUsers = \App\Models\User::latest()->take(5)->get();

    // Geographic Distribution
    $contractsByGovernorate = \App\Models\Contract::selectRaw('governorates.name, COUNT(*) as count')
        ->join('governorates', 'contracts.governorate_id', '=', 'governorates.id')
        ->groupBy('governorates.name')
        ->orderBy('count', 'desc')
        ->take(5)
        ->get();

    // Asset Types Distribution
    $contractsByAssetType = \App\Models\Contract::selectRaw('asset_types.name, COUNT(*) as count')
        ->join('asset_types', 'contracts.asset_type_id', '=', 'asset_types.id')
        ->groupBy('asset_types.name')
        ->orderBy('count', 'desc')
        ->take(5)
        ->get();

    // Dashboard Notifications/Alerts
    $overduePaymentsList = \App\Models\Payment::with(['contract.tenant'])
        ->where('status', 'overdue')
        ->where('end_date', '<', now())
        ->take(5)
        ->get();

    $expiringContracts = \App\Models\Contract::with(['tenant', 'owner'])
        ->where('status', 'active')
        ->where('start_date', '<=', now()->addDays(30))
        ->take(5)
        ->get();

    $pendingVerifications = \App\Models\User::whereNull('phone_number_verified_at')
        ->orWhereNull('id_verified_at')
        ->take(5)
        ->get();

    // Recent Payments
    $recentPayments = \App\Models\Payment::with(['contract.tenant'])
        ->latest()
        ->take(5)
        ->get();

    // Monthly Contract Trends (last 6 months)
    $monthlyContracts = [];
    for ($i = 5; $i >= 0; $i--) {
        $date = now()->subMonths($i);
        $monthlyContracts[] = [
            'month' => $date->format('M Y'),
            'count' => \App\Models\Contract::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count()
        ];
    }

    // Monthly Payment Trends
    $monthlyPayments = [];
    for ($i = 5; $i >= 0; $i--) {
        $date = now()->subMonths($i);
        $monthlyPayments[] = [
            'month' => $date->format('M Y'),
            'count' => \App\Models\Payment::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count()
        ];
    }

    return view('admin.dashboard', compact(
        'totalPayments', 'paidPayments', 'pendingPayments', 'overduePayments',
        'totalContracts', 'activeContracts', 'expiredContracts', 'terminatedContracts',
        'recentContracts', 'totalUsers', 'verifiedUsers', 'idVerifiedUsers', 'recentUsers',
        'contractsByGovernorate', 'contractsByAssetType',
        'overduePaymentsList', 'expiringContracts', 'pendingVerifications', 'recentPayments',
        'monthlyContracts', 'monthlyPayments'
    ));
  }

  public function logout(Request $request)
  {
    Auth::logout();
    return redirect()->route('login')->with('success', __('admin.logout_successful'));
  }


}
