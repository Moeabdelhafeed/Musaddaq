<?php

namespace App\Http\Controllers\User\Notification;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function getNotifications(Request $request)
    {
        $request->validate([
            'paginate' => 'nullable|integer|min:1',
        ]);

        $user = $request->user();

        $notifications = $user->notifications();


        $paginate = $request->paginate;
        if (!$paginate) {
            $notifications = $notifications->get();
        } else {
            $notifications = $notifications->paginate($paginate);
        }

        return ApiResponse::success($notifications);
    }
}
