<?php

namespace App\Controllers;

use App\Models\NotificationsModel;

class Notifications extends BaseController
{
    public function delete($notificationId)
    {
        $notificationModel = new NotificationsModel();
        $notificationModel->delete($notificationId);

        return redirect()->to(base_url('dashboard'))->with('success', 'Notification deleted.');
    }
}
