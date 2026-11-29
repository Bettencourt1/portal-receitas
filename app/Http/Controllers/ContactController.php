<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContactController
{
    public function index()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'min:2', 'max:120'],
                'email' => ['required', 'email', 'max:255'],
                'subject' => ['required', 'string', 'min:3', 'max:180'],
                'message' => ['required', 'string', 'min:10', 'max:3000'],
            ],
            [
                'name.required' => 'O teu nome é obrigatório.',
                'name.min' => 'O nome deve ter pelo menos :min caracteres.',
                'name.max' => 'O nome não pode exceder :max caracteres.',
                'email.required' => 'O endereço de email é obrigatório.',
                'email.email' => 'Introduz um endereço de email válido.',
                'email.max' => 'O email não pode exceder :max caracteres.',
                'subject.required' => 'O assunto é obrigatório.',
                'subject.min' => 'O assunto deve ter pelo menos :min caracteres.',
                'subject.max' => 'O assunto não pode exceder :max caracteres.',
                'message.required' => 'A mensagem é obrigatória.',
                'message.min' => 'A mensagem deve ter pelo menos :min caracteres.',
                'message.max' => 'A mensagem não pode exceder :max caracteres.',
            ]
        );

        Log::info('Nova mensagem de contacto recebida no Portal de Receitas.', [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
        ]);

        return redirect()->route('contact.index')
            ->with('success', 'Mensagem enviada com sucesso! Obrigado pelo contacto.');
    }
}