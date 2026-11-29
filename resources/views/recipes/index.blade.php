<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px;">
            <h2 style="font-size: 20px; font-weight: 600; color: #1f2937; margin: 0;">
                Receitas
            </h2>
            @auth
                <a href="{{ route('recipes.create') }}"
                   style="padding: 8px 16px; background-color: #1f2937; color: #ffffff; font-size: 13px; font-weight: 600; border-radius: 8px; text-decoration: none; white-space: nowrap;">
                    + Nova Receita
                </a>
            @endauth
        </div>
    </x-slot>

    <div style="padding: 24px 0;">
        <div style="max-width: 1100px; margin: 0 auto; padding: 0 16px; display: flex; flex-direction: column; gap: 20px;">

            @if (session('success'))
                <div style="padding: 12px 16px; background-color: #dcfce7; border: 1px solid #86efac; color: #166534; border-radius: 10px; font-size: 14px; font-weight: 500;">
                    {{ session('success') }}
                </div>
            @endif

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

            {{-- Barra de pesquisa, categoria, ordenação e botões numa linha --}}
            <form method="GET" action="{{ route('recipes.index') }}"
                  style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 14px 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; flex-wrap: wrap; align-items: center; gap: 10px;">

                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Pesquisar título ou ingrediente..."
                       style="flex: 2 1 220px; min-width: 180px; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; background-color: #ffffff;">

                <select name="category_id"
                        style="flex: 1 1 160px; min-width: 150px; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; background-color: #ffffff;">
                    <option value="">Todas as categorias</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <select name="sort"
                        style="flex: 1 1 150px; min-width: 140px; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; background-color: #ffffff;">
                    <option value="latest" @selected(request('sort', 'latest') === 'latest')>Mais recentes</option>
                    <option value="title_asc" @selected(request('sort') === 'title_asc')>Título (A–Z)</option>
                    <option value="title_desc" @selected(request('sort') === 'title_desc')>Título (Z–A)</option>
                    <option value="prep_asc" @selected(request('sort') === 'prep_asc')>Tempo menor</option>
                    <option value="prep_desc" @selected(request('sort') === 'prep_desc')>Tempo maior</option>
                </select>

                <div style="display: flex; align-items: center; gap: 8px;">
                    <button type="submit"
                            style="padding: 8px 16px; background-color: #1f2937; color: #ffffff; font-size: 13px; font-weight: 600; border: none; border-radius: 8px; cursor: pointer;">
                        Filtrar
                    </button>
                    <a href="{{ route('recipes.index') }}"
                       style="padding: 8px 14px; background-color: #f3f4f6; color: #374151; font-size: 13px; font-weight: 500; border: 1px solid #e5e7eb; border-radius: 8px; text-decoration: none;">
                        Limpar
                    </a>
                </div>
            </form>

            @if ($recipes->isEmpty())
                <div style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 32px; text-align: center; color: #6b7280; font-size: 14px;">
                    Ainda não existem receitas para mostrar.
                </div>
            @else
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(460px, 1fr)); gap: 16px;">
                    @foreach ($recipes as $recipe)
                        <div style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); overflow: hidden; display: flex; flex-direction: column; justify-content: space-between;">

                            {{-- Corpo do cartão: miniatura à esquerda + detalhes à direita --}}
                            <div style="padding: 16px; display: flex; align-items: center; gap: 16px;">
                                @if ($recipe->image_url)
                                    <a href="{{ route('recipes.show', $recipe) }}"
                                       style="width: 155px; height: 105px; flex-shrink: 0; overflow: hidden; border-radius: 10px; border: 1px solid #e5e7eb; background-color: #f9fafb; display: block;">
                                        <img src="{{ $recipe->image_url }}"
                                             alt="{{ $recipe->title }}"
                                             style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                    </a>
                                @else
                                    <div style="width: 155px; height: 105px; flex-shrink: 0; border-radius: 10px; border: 1px solid #e5e7eb; background-color: #f9fafb; color: #9ca3af; font-size: 12px; display: flex; align-items: center; justify-content: center;">
                                        Sem imagem
                                    </div>
                                @endif

                                <div style="flex: 1; min-width: 0;">
                                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 6px;">
                                        <span style="background-color: #fef3c7; color: #92400e; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 2px 9px; border-radius: 9999px;">
                                            {{ $recipe->category->name ?? 'Sem categoria' }}
                                        </span>
                                        @if ($recipe->prep_time)
                                            <span style="background-color: #f3f4f6; color: #374151; font-size: 12px; font-weight: 600; padding: 2px 9px; border-radius: 9999px;">
                                                {{ $recipe->prep_time }} min
                                            </span>
                                        @endif
                                    </div>

                                    <h3 style="font-size: 18px; font-weight: 700; color: #111827; margin: 0; line-height: 1.3;">
                                        <a href="{{ route('recipes.show', $recipe) }}" style="color: inherit; text-decoration: none;">
                                            {{ $recipe->title }}
                                        </a>
                                    </h3>

                                    @if ($recipe->user)
                                        <p style="font-size: 12px; color: #6b7280; margin: 6px 0 0 0;">
                                            Por <strong style="color: #374151;">{{ $recipe->user->name }}</strong>
                                        </p>
                                    @endif
                                </div>
                            </div>

                            {{-- Rodapé do cartão com ações --}}
                            <div style="padding: 10px 16px; background-color: #f9fafb; border-top: 1px solid #f3f4f6; display: flex; align-items: center; justify-content: space-between; font-size: 13px;">
                                <a href="{{ route('recipes.show', $recipe) }}"
                                   style="color: #111827; font-weight: 600; text-decoration: none;">
                                    Ver receita →
                                </a>

                                @if (auth()->check() && (auth()->id() === $recipe->user_id || auth()->user()?->is_admin))
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <a href="{{ route('recipes.edit', $recipe) }}"
                                           style="color: #2563eb; font-weight: 500; text-decoration: none;">
                                            Editar
                                        </a>
                                        <form method="POST" action="{{ route('recipes.destroy', $recipe) }}"
                                              style="display: inline-block; margin: 0;"
                                              onsubmit="return confirm('Tens a certeza que queres apagar esta receita?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    style="background: none; border: none; padding: 0; color: #dc2626; font-weight: 500; font-size: 13px; cursor: pointer;">
                                                Apagar
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>

                        </div>
                    @endforeach
                </div>

                <div>
                    {{ $recipes->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>