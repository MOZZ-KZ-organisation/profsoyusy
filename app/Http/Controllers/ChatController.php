<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendMessageRequest;
use App\Http\Resources\ChatResource;
use App\Http\Resources\MessageResource;
use App\Models\Chat;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if ($user->role->name === 'admin') {
            $chats = Chat::with('user')->get();
        } else {
            $chats = Chat::where('user_id', $user->id)->with('admin')->get();
        }
        return ChatResource::collection($chats);
    }

    public function startChat(SendMessageRequest $request)
    {
        $user = $request->user();
        $admin = User::whereHas('role', function ($query) {
            $query->where('name', 'admin');
        })->firstOrFail();        
        $chat = Chat::firstOrCreate([
            'user_id' => $user->id,
            'admin_id' => $admin->id,
        ]);
        $message = $chat->messages()->create([
            'sender_id' => $user->id,
            'message' => $request->message,
        ]);
        return new MessageResource($message);
    }

    public function sendMessage(SendMessageRequest $request, Chat $chat)
    {
        $message = $chat->messages()->create([
            'sender_id' => $request->user()->id,
            'message' => $request->message,
        ]);
        return new MessageResource($message);
    }

    public function getMessages(Chat $chat)
    {
        $messages = $chat->messages()->orderBy('created_at')->get();
        return MessageResource::collection($messages);
    }

    public function markAsRead(Message $message)
    {
        $message->update(['is_read' => true]);
        return response()->json(['status' => 'ok']);
    }
}