<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::where('id', '!=', auth()->id())->get();
        return view('chat.index', compact('users'));
    }

    public function fetchMessages($id)
    {

        $Messages = Message::where(function ($query) use ($id) {

            $query->where('sender_id', auth()->id())->where('receiver_id', $id); //id verify kar raha hai ki sender id logged in user ki id ke barabar hai aur receiver id url se aayi hui id ke barabar hai

        })->orwhere(function ($query) use ($id) { //orwhere use kar raha hai kyuki hume dono tarah ke messages chahiye, jisme sender logged in user ho aur receiver url se aayi hui id ho, ya fir sender url se aayi hui id ho aur receiver logged in user ho

            $query->where('sender_id', $id)->where('receiver_id', auth()->id()); // id verify kar raha hai ki sender id url se aayi hui id ke barabar hai aur receiver id logged in user ki id ke barabar hai

        })->get();

        return response()->json($Messages);
    }

    public function sendMessage(Request $request)
    {
        $message = Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
        ]);

        // Broadcast Event

        broadcast(new MessageSent($message))->toOthers();

        return response()->json($message);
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
