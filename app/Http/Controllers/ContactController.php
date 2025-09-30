<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Aquí puedes enviar el correo o guardar el mensaje en la base de datos
        Mail::raw($validated['message'], function ($message) use ($validated) {
            $message->to('info@yourskateshop.com')
                ->subject($validated['subject'])
                ->from($validated['email'], $validated['name']);
        });

        return redirect()->route('contact')->with('success', 'Mensaje enviado correctamente.');
    }
}
