<?php
namespace App\Http\Controllers;

use App\Models\CommunityChat;
use Illuminate\Http\Request;

class CommunityChatController extends Controller
{
    public function index()
    {
        // Fetch the latest 5 messages
        $messages = CommunityChat::latest()->take(5)->get();

        return view('community', compact('messages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
        ]);

        // Automatically fetch the logged-in user's name
        $playerName = auth()->user()->name; 

        CommunityChat::create([
            'player_name' => $playerName,
            'message' => $request->message,
        ]);

        return redirect()->back()->with('success', 'Message sent successfully!');
    }

    public function refresh()
    {
        $messages = CommunityChat::latest()->take(5)->get();
        return response()->json($messages);
    }
}
