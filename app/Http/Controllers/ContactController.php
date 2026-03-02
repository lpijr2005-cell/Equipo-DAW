<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    public function showForm()
    {
        return view('contact', ['user' => Auth::user()]);
    }

    public function send(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:30',
            'subject' => 'required|string|max:100',
            'text' => 'required|string',
        ]);

        Message::create([
            'name' => $user ? $user->name : $request->name,
            'subject' => $request->subject,
            'text' => $request->text,
            'readed' => false,
        ]);

        return redirect()->back()->with('success', 'Mensaje enviado correctamente.');
    }

    public function messages()
    {
        // Trae todos los mensajes, los más recientes primero
        $messages = Message::latest()->get();

        return view('contact.messages', compact('messages'));
    }

}
