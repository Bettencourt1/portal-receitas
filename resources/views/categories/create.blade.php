<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px;">
            <h2 style="font-size: 20px; font-weight: 600; color: #1f2937; margin: 0;">
                Nova Categoria
            </h2>
            <a href="{{ route('categories.index') }}"
               style="padding: 8px 14px; border-radius: 8px; background-color: #e5e7eb; color: #1f2937; font-size: 13px; font-weight: 500; text-decoration: none; white-space: nowrap;">
                Voltar
            </a>
        </div>
    </x-slot>

    <div style="padding: 24px 0;">
        <div style="max-width: 720px; margin: 0 auto; padding: 0 16px;">

            @if ($errors->any())
                <div style="margin-bottom: 18px; padding: 14px 16px; background-color: #fef2f2; border: 1px solid #fecaca; color: #991b1b; border-radius: 12px; font-size: 13px;">
                    <div style="font-weight: 700; margin-bottom: 6px;">Corrige os seguintes campos:</div>
                    <ul style="margin: 0; padding-left: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('categories.store') }}"
                  style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; flex-direction: column; gap: 18px;">
                @csrf

                <div>
                    <label for="name" style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                        Nome *
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                           placeholder="Ex.: Sobremesas"
                           style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; background-color: #ffffff;">
                </div>

                <div>
                    <label for="description" style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                        Descrição (opcional)
                    </label>
                    <textarea id="description" name="description" rows="4"
                              placeholder="Breve descrição da categoria..."
                              style="width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; line-height: 1.5; color: #111827; background-color: #ffffff;">{{ old('description') }}</textarea>
                </div>

                <div style="padding-top: 12px; border-top: 1px solid #f3f4f6; display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                    <a href="{{ route('categories.index') }}"
                       style="padding: 9px 16px; background-color: #f3f4f6; color: #374151; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 13px; font-weight: 500; text-decoration: none;">
                        Cancelar
                    </a>
                    <button type="submit"
                            style="padding: 9px 18px; background-color: #1f2937; color: #ffffff; border: none; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
                        Guardar Categoria
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>