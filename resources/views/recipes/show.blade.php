<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight truncate">
                {{ $recipe->title }}
            </h2>
            <a href="{{ route('recipes.index') }}"
               style="padding: 8px 14px; border-radius: 8px; background-color: #e5e7eb; color: #1f2937; font-size: 14px; font-weight: 500; text-decoration: none; white-space: nowrap;">
                Voltar às receitas
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8" style="display: flex; flex-direction: column; gap: 20px;">
            <div style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); text-align: left;">

                {{-- Topo: dados da receita à esquerda + imagem à direita --}}
                <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 20px; padding-bottom: 20px; border-bottom: 1px solid #f3f4f6;">
                    <div style="flex: 1 1 340px; min-width: 0;">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px; flex-wrap: wrap;">
                            <span style="background-color: #fef3c7; color: #92400e; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 3px 10px; border-radius: 9999px;">
                                {{ $recipe->category->name ?? 'Sem categoria' }}
                            </span>
                            @if ($recipe->prep_time)
                                <span style="background-color: #f3f4f6; color: #374151; font-size: 12px; font-weight: 600; padding: 3px 10px; border-radius: 9999px;">
                                    {{ $recipe->prep_time }} min
                                </span>
                            @endif
                        </div>

                        <h1 style="font-size: 26px; font-weight: 700; color: #111827; line-height: 1.25; margin: 0;">
                            {{ $recipe->title }}
                        </h1>

                        @if ($recipe->user)
                            <p style="font-size: 13px; color: #6b7280; margin-top: 6px;">
                                Por <strong style="color: #374151;">{{ $recipe->user->name }}</strong>
                            </p>
                        @endif

                        @if (auth()->check() && (auth()->id() === $recipe->user_id || auth()->user()?->is_admin))
                            <div style="display: flex; align-items: center; gap: 10px; margin-top: 14px;">
                                <a href="{{ route('recipes.edit', $recipe) }}"
                                   style="display: inline-block; padding: 6px 14px; background-color: #2563eb; color: #ffffff; font-size: 13px; font-weight: 500; border-radius: 8px; text-decoration: none;">
                                    Editar
                                </a>

                                <form method="POST" action="{{ route('recipes.destroy', $recipe) }}"
                                      style="display: inline-block; margin: 0;"
                                      onsubmit="return confirm('Tens a certeza que queres apagar esta receita?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            style="padding: 6px 14px; background-color: #dc2626; color: #ffffff; font-size: 13px; font-weight: 500; border: none; border-radius: 8px; cursor: pointer;">
                                        Apagar
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>

                    @if ($recipe->image_url)
                        <div style="width: 280px; height: 185px; flex-shrink: 0; overflow: hidden; border-radius: 10px; border: 1px solid #e5e7eb; background-color: #f9fafb;">
                            <img src="{{ $recipe->image_url }}"
                                 alt="{{ $recipe->title }}"
                                 style="width: 100%; height: 100%; object-fit: cover; display: block;">
                        </div>
                    @endif
                </div>

                {{-- Corpo: Ingredientes e Modo de preparação em duas colunas separadas --}}
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px; margin-top: 20px;">
                    <div style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 16px;">
                        <h3 style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #111827; margin: 0 0 10px 0;">
                            Ingredientes
                        </h3>
                        <div style="font-size: 14px; color: #374151; line-height: 1.6; white-space: pre-line;">
                            {{ $recipe->ingredients }}
                        </div>
                    </div>

                    <div style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 16px;">
                        <h3 style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #111827; margin: 0 0 10px 0;">
                            Modo de preparação
                        </h3>
                        <div style="font-size: 14px; color: #374151; line-height: 1.6; white-space: pre-line;">
                            {{ $recipe->instructions }}
                        </div>
                    </div>
                </div>

            </div>

            {{-- Destaque aleatório nas páginas públicas --}}
            @if ($featuredRecipe)
                <div style="background-color: #ffffff; border: 1px solid #fde68a; border-radius: 14px; padding: 16px 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 14px; flex: 1 1 340px; min-width: 0;">
                        @if ($featuredRecipe->image_url)
                            <a href="{{ route('recipes.show', $featuredRecipe) }}"
                               style="width: 92px; height: 68px; flex-shrink: 0; overflow: hidden; border-radius: 10px; border: 1px solid #e5e7eb; background-color: #f9fafb; display: block;">
                                <img src="{{ $featuredRecipe->image_url }}"
                                     alt="{{ $featuredRecipe->title }}"
                                     style="width: 100%; height: 100%; object-fit: cover; display: block;">
                            </a>
                        @endif

                        <div style="min-width: 0;">
                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <span style="background-color: #fef3c7; color: #92400e; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 2px 9px; border-radius: 9999px;">
                                    Destaque aleatório
                                </span>
                                <span style="font-size: 12px; color: #6b7280; font-weight: 500;">
                                    {{ $featuredRecipe->category->name ?? 'Sem categoria' }}
                                </span>
                                @if ($featuredRecipe->prep_time)
                                    <span style="font-size: 12px; color: #6b7280;">
                                        • {{ $featuredRecipe->prep_time }} min
                                    </span>
                                @endif
                            </div>

                            <div style="font-size: 16px; font-weight: 700; color: #111827; margin-top: 4px;">
                                <a href="{{ route('recipes.show', $featuredRecipe) }}" style="color: inherit; text-decoration: none;">
                                    {{ $featuredRecipe->title }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('recipes.show', $featuredRecipe) }}"
                       style="padding: 8px 14px; background-color: #fef3c7; color: #92400e; font-size: 13px; font-weight: 600; border-radius: 8px; text-decoration: none; white-space: nowrap;">
                        Ver destaque →
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>