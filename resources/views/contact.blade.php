<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px;">
            <h2 style="font-size: 20px; font-weight: 600; color: #1f2937; margin: 0;">
                Contacto
            </h2>
            <a href="{{ route('recipes.index') }}"
               style="padding: 8px 14px; border-radius: 8px; background-color: #e5e7eb; color: #1f2937; font-size: 13px; font-weight: 500; text-decoration: none; white-space: nowrap;">
                Voltar às receitas
            </a>
        </div>
    </x-slot>

    <div style="padding: 24px 0;">
        <div style="max-width: 1020px; margin: 0 auto; padding: 0 16px; display: flex; flex-direction: column; gap: 20px;">

            @if (session('success'))
                <div style="padding: 12px 16px; background-color: #dcfce7; border: 1px solid #86efac; color: #166534; border-radius: 10px; font-size: 14px; font-weight: 500;">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div style="padding: 14px 16px; background-color: #fef2f2; border: 1px solid #fecaca; color: #991b1b; border-radius: 12px; font-size: 13px;">
                    <div style="font-weight: 700; margin-bottom: 6px;">Corrige os seguintes campos:</div>
                    <ul style="margin: 0; padding-left: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; align-items: start;">

                {{-- Informações de contacto --}}
                <div style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <span style="background-color: #fef3c7; color: #92400e; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 2px 9px; border-radius: 9999px;">
                            Informações
                        </span>
                        <h1 style="font-size: 22px; font-weight: 700; color: #111827; margin: 8px 0 6px 0;">
                            Fala connosco
                        </h1>
                        <p style="font-size: 14px; color: #6b7280; line-height: 1.55; margin: 0;">
                            Tens sugestões de receitas, dúvidas sobre o portal ou queres partilhar feedback? Envia uma mensagem através do formulário.
                        </p>
                    </div>

                    <div style="border-top: 1px solid #f3f4f6; padding-top: 14px; display: flex; flex-direction: column; gap: 10px; font-size: 13px; color: #374151;">
                        <div>
                            <strong style="color: #111827;">Projeto:</strong> Portal de Receitas (ACR — CTeSP TPSI)
                        </div>
                        <div>
                            <strong style="color: #111827;">Email de suporte:</strong> suporte@portalreceitas.pt
                        </div>
                        <div>
                            <strong style="color: #111827;">Localização:</strong> Região Autónoma da Madeira, Portugal
                        </div>
                    </div>
                </div>

                {{-- Formulário de contacto --}}
                <form method="POST" action="{{ route('contact.send') }}"
                      style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; flex-direction: column; gap: 16px;">
                    @csrf

                    <div>
                        <label for="name" style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                            Nome *
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required
                               placeholder="O teu nome"
                               style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; background-color: #ffffff;">
                    </div>

                    <div>
                        <label for="email" style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                            Email *
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required
                               placeholder="exemplo@dominio.pt"
                               style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; background-color: #ffffff;">
                    </div>

                    <div>
                        <label for="subject" style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                            Assunto *
                        </label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required
                               placeholder="Ex.: Sugestão de nova categoria"
                               style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; background-color: #ffffff;">
                    </div>

                    <div>
                        <label for="message" style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                            Mensagem *
                        </label>
                        <textarea id="message" name="message" rows="4" required
                                  placeholder="Escreve aqui a tua mensagem..."
                                  style="width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; line-height: 1.5; color: #111827; background-color: #ffffff;">{{ old('message') }}</textarea>
                    </div>

                    <div style="padding-top: 8px; border-top: 1px solid #f3f4f6; display: flex; justify-content: flex-end;">
                        <button type="submit"
                                style="padding: 9px 18px; background-color: #1f2937; color: #ffffff; border: none; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
                            Enviar Mensagem
                        </button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</x-app-layout>