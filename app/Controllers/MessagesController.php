<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MessageModel;

class MessagesController extends BaseController
{
    public function index()
    {
         $model = new \App\Models\MessageModel();

        $messages = $model->orderBy('created_at', 'DESC')->findAll();

        // Mark messages as viewed
        foreach ($messages as &$message) {
            if (!$message['is_viewed']) {
                $model->update($message['id'], ['is_viewed' => 1]);
                $message['is_viewed'] = 1; // Update in the local array as well
            }
        }

        // pass data dashboard view
        return view('dashboard/messages', ['messages' => $messages, 'passLink' => 'messages']);
    }


    public function unreadMessages()
    {
        $model = new \App\Models\MessageModel();

        $unread = $model
            ->select('name, subject, created_at')
            ->where('is_viewed', 0)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return $this->response->setJSON($unread);
    }

    
public function delete($message_id){

    $model = new \App\Models\MessageModel();

    // Validate the message ID
    if (!$message_id || !is_numeric($message_id)) {
        return redirect()->back()->with('error', 'Invalid message ID.');
    }

    // check if the user is a sudo user 
    if (session()->get('userData')['userRole'] != 'SUDO') {
        return redirect()->back()->with('error', 'You do not have permission to delete messages.');
        exit();
    }

    // Attempt to delete the message
    if ($model->delete($message_id)) {
        return redirect()->back()->with('success', 'Message deleted successfully.');
    } else {
        return redirect()->back()->with('error', 'Failed to delete message. Please try again.');
    }
}


}
