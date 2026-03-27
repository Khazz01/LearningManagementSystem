<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\LiveChat;
use App\Models\User;
use Carbon\Carbon;

class LiveChatController extends Controller
{
    //
    public function SendMessage(Request $request){

        $request->validate([
        'msg' => 'required|string|max:1000'
        ]);

        $id = auth()->user()->id;
        $staff_id = $request->receiver_id;
        $dump = Order::where('user_id', $id)->pluck('staff_id')->toArray();
        
        if (!in_array($staff_id, $dump)) {
             return response()->json([
                'status' => 'error',
                'message' => 'You need to register a course with this instructor first'
            ], 403);
        }
            LiveChat::create([
                'sender_id' => $id,
                'receiver_id' => $staff_id,
                'message' => $request->msg,
                'created_at' => Carbon::now(),
            ]);
            
            return response()->json([
                'status' => 'success',
                'message' => 'Message Sent successfully'
            ], 200);
    }

    public function ReplyMessage(Request $request){

        $request->validate([
        'msg' => 'required|string|max:1000'
        ]);

        $id = auth()->user()->id;
    
            LiveChat::create([
                'sender_id' => $id,
                'receiver_id' => $request->receiver_id,
                'message' => $request->msg,
                'created_at' => Carbon::now(),
            ]);
            
            return response()->json([
                'status' => 'success',
                'message' => 'Message Sent successfully'
            ], 200);
    }

    public function StudentLiveChats() {
        $id = auth()->user()->id;
        $profile = User::find($id);

        $messages = LiveChat::where('sender_id', $id)->select('message')->orderBy('id', 'ASC')->get();
        // dd($messages);

        $receiverProfile = User::whereIn(
            'id',
            LiveChat::where('sender_id', $id)->pluck('receiver_id')->unique()
        )->get();

        return view('frontend.dashboard.student_messages', compact('messages', 'profile', 'receiverProfile'));
    }

    public function StaffLiveChats(){
        return view('staff.Backend.Livechats.chats');
    }

    public function GetAllUsersChat(){
        $id = auth()->user()->id;
        $profile = User::find($id);
        $chats = LiveChat::orderBy('id', 'DESC')->where('sender_id', $id)->orWhere('receiver_id', $id)->get();

        $users = $chats->map(function($chat){
            return $chat->sender_id === auth()->id()
                ? $chat->receiver   // if I sent → show receiver
                : $chat->sender;    // if I received → show sender
        })
        ->unique('id')
        ->values();

        return $users;
    }

    public function GetUserMessages($id){
         $selectedUser = User::find($id);
         $loggedinUser = User::find(auth()->id());
         if ($selectedUser) {
            $messages = LiveChat::orderBy('id', 'ASC')
                ->where(function($q) use ($id) {
                    $q->where('receiver_id', $id)
                    ->where('sender_id', auth()->id());
                })
                ->orWhere(function($q) use ($id) {
                    $q->where('sender_id', $id)
                    ->where('receiver_id', auth()->id());
                })->with('user')->get();
         }else {
            abort(404);
         }
        // dd($messages);
         return response()->json([
            'messages' => $messages,
            'selectedUser' => $selectedUser,
            'loggedinUser' => $loggedinUser,
         ]);
    }
   
}
