<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
            <h2 style="font-size: 20px; font-weight: 600; color: #1f2937; margin: 0;">
                Categoria: {{ $category->name }}
            </h2>
            <a href="{{ route('categories.index') }}"
               style="padding: 8px 14px; border-radius: 8px; background-color: #e5e7eb; color: #1f2937; font-size: 13px; font-weight: 500; text-decoration: none; white-space: nowrap;">
                Voltar às categorias
            </a>
        </div>
    </x-slot>

    <div style="padding: 24px 0;">
        <div style="max-width: 1020px; margin: 0 auto; padding: 0 16px; display: flex; flex-direction: column; gap: 20px;">

            {{-- Detalhe da categoria --}}
            <div style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                    <div>
                        <span style="background-color: #fef3c7; color: #92400e; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 2px 9px; border-radius: 9999px;">
                            Categoria
                        </span>
                        <h1 style="font-size: 24px; font-weight: 700; color: #111827; margin: 8px 0 0 0;">
                            {{ $category->name }}
                        </h1>
                    </div>

                    <span style="background-color: #f3f4f6; color: #374151; font-size: 13px; font-weight: 600; padding: 6px 12px; border-radius: 9999px;">
                        {{ $recipes->total() }} {{ $recipes->total() === 1 ? 'receita associada' : 'receitas associadas' }}
                    </span>
                </div>

                @if ($category->description)
                    <p style="font-size: 14px; color: #4b5563; line-height: 1.6; margin: 14px 0 0 0;">
                        {{ $category->description }}
                    </p>
                @else
                    <p style="font-size: 13px; color: #9ca3af; margin: 14px 0 0 0;">
                        Esta categoria ainda não tem descrição.
                    </p>
                @endif
            </div>

            {{-- Lista de receitas relacionadas (1:N) --}}
            <div style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); overflow: hidden;">
                <div style="padding: 16px 20px; border-bottom: 1px solid #f3f4f6; display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                    <h3 style="font-size: 16px; font-weight: 700; color: #111827; margin: 0;">
                        Receitas nesta categoria
                    </h3>
                    <a href="{{ route('recipes.index', ['category_id' => $category->id]) }}"
                       style="font-size: 13px; font-weight: 500; color: #2563eb; text-decoration: none;">
                        Filtrar no catálogo
                    </a>
                </div>

                @if ($recipes->isEmpty())
                    <div style="padding: 28px 20px; text-align: center; color: #6b7280; font-size: 14px;">
                        Ainda não existem receitas associadas a esta categoria.
                    </div>
                @else
                    @foreach ($recipes as $recipe)
                        <div style="padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; {{ ! $loop->last ? 'border-bottom: 1px solid #f3f4f6;' : '' }}">
                            <div style="min-width: 0; flex: 1 1 280px;">
                                <a href="{{ route('recipes.show', $recipe) }}"
                                   style="font-size: 16px; font-weight: 700; color: #111827; text-decoration: none;">
                                    {{ $recipe->title }}
                                </a>
                                <div style="display: flex; align-items: center; gap: 10px; margin-top: 5px; font-size: 12px; color: #6b7280; flex-wrap: wrap;">
                                    @if ($recipe->prep_time)
                                        <span>{{ $recipe->prep_time }} min</span>
                                    @endif
                                    @if ($recipe->user)
                                        <span>• Por <strong style="color: #374151;">{{ $recipe->user->name }}</strong></span>
                                    @endif
                                </div>
                            </div>

                            <a href="{{ route('recipes.show', $recipe) }}"
                               style="font-size: 13px; font-weight: 600; color: #111827; text-decoration: none;">
                                Ver receita →
                            </a>
                        </div>
                    @endforeach
                @endif
            </div>

            @if ($recipes->hasPages())
                <div>
                    {{ $recipes->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>