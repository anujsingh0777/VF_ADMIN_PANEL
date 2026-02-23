<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class NotificationController extends Controller
{
    public function sendNotification(Request $request)
    {
        $messaging = app('firebase.messaging');

        $message = CloudMessage::withTarget('token', $request->fcm_token)
            ->withNotification(Notification::create(
                'New Message',
                'You received a new reply'
            ));

        $messaging->send($message);

        return response()->json(['success' => true]);
    }
}