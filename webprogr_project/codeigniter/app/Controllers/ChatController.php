<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class ChatController extends BaseController
{
    public function overview()
    {
        $data['sender_id'] = $this->request->getVar('sender');

        $header = view('header') ;
        $content = view('chat_overview', $data);
        $footer = view('footer');

        return $header . $content . $footer;
    }
    
    public function viewChat()
    {
        $data = [];
        $data['sender_id'] = $this->request->getVar('sender');
        $data['receiver_id'] = $this->request->getVar('receiver');

        $header = view('header') ;
        $content = view('chat_view', $data);
        $footer = view('footer');

        return $header . $content . $footer;
    }

    public function viewChatFoodtruck()
    {
        $data = [];
        $data['sender_id'] = $this->request->getVar('sender');
        $data['receiver_id'] = $this->request->getVar('receiver');

        $header = view('header') ;
        $content = view('foodtruck_chat_view', $data);
        $footer = view('footer');

        return $header . $content . $footer;
    }
    
    public function sendMessage()
    {
        $data = [
            'sender_id' => $this->request->getPost('sender_id'),
            'receiver_id' => $this->request->getPost('receiver_id'),
            'message' => $this->request->getPost('message'),
            'timestamp' => date('Y-m-d H:i:s'),
        ];
    
        $chatModel = new \App\Models\MessageModel();
        $chatModel->insert($data);
    
        return redirect()->to(base_url('chat/view?sender=' . $data['sender_id'] . '&receiver=' . $data['receiver_id']));
    }

    public function sendMessageFT()
    {
        $data = [
            'sender_id' => $this->request->getPost('sender_id'),
            'receiver_id' => $this->request->getPost('receiver_id'),
            'message' => $this->request->getPost('message'),
            'timestamp' => date('Y-m-d H:i:s'),
        ];
    
        $chatModel = new \App\Models\MessageModel();
        $chatModel->insert($data);
    
        return redirect()->to(base_url('chatfoodtruck/view?sender=' . $data['sender_id'] . '&receiver=' . $data['receiver_id']));
    }

}
