<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
            <h2 style="font-size: 20px; font-weight: 600; color: #1f2937; margin: 0;">
                Painel de Controlo
            </h2>
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <a href="{{ route('categories.index') }}"
                   style="padding: 8px 14px; background-color: #f3f4f6; color: #374151; border: 1px solid #e5e7eb; font-size: 13px; font-weight: 500; border-radius: 8px; text-decoration: none; white-space: nowrap;">
                    Gerir Categorias
                </a>
                <a href="{{ route('recipes.create') }}"
                   style="padding: 8px 16px; background-color: #1f2937; color: #ffffff; font-size: 13px; font-weight: 600; border-radius: 8px; text-decoration: none; white-space: nowrap;">
                    + Nova Receita
                </a>
            </div>
        </div>
    </x-slot>

    <div style="padding: 24px 0;">
        <div style="max-width: 1100px; margin: 0 auto; padding: 0 16px; display: flex; flex-direction: column; gap: 20px;">

            {{-- Boas-vindas --}}
            <div style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 20px 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                <div>
                    <span style="background-color: #fef3c7; color: #92400e; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 2px 9px; border-radius: 9999px;">
                        Área pessoal
                    </span>
                    <h1 style="font-size: 22px; font-weight: 700; color: #111827; margin: 8px 0 4px 0;">
                        Olá, {{ Auth::user()->name }}!
                    </h1>
                    <p style="font-size: 14px; color: #6b7280; margin: 0;">
                        Acompanha as tuas receitas, gere categorias e acede rapidamente às ações do portal.
                    </p>
                </div>

                <a href="{{ route('recipes.index', ['mine' => 1]) }}"
                   style="padding: 8px 14px; background-color: #f9fafb; color: #111827; border: 1px solid #d1d5db; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none;">
                    Ver as minhas receitas →
                </a>
            </div>

            {{-- Cartões de estatísticas --}}
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
                <div style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 18px 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                    <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280;">
                        As minhas receitas
                    </div>
                    <div style="font-size: 28px; font-weight: 700; color: #111827; margin-top: 6px;">
                        {{ $myRecipesCount }}
                    </div>
                    <div style="font-size: 12px; color: #6b7280; margin-top: 4px;">
                        Criadas pela tua conta
                    </div>
                </div>

                <div style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 18px 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                    <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280;">
                        Total de receitas
                    </div>
                    <div style="font-size: 28px; font-weight: 700; color: #111827; margin-top: 6px;">
                        {{ $totalRecipesCount }}
                    </div>
                    <div style="font-size: 12px; color: #6b7280; margin-top: 4px;">
                        Publicadas no portal
                    </div>
                </div>

                <div style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 18px 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                    <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280;">
                        Categorias ativas
                    </div>
                    <div style="font-size: 28px; font-weight: 700; color: #111827; margin-top: 6px;">
                        {{ $categoriesCount }}
                    </div>
                    <div style="font-size: 12px; color: #6b7280; margin-top: 4px;">
                        Disponíveis para classificar
                    </div>
                </div>
            </div>

            {{-- Últimas receitas do utilizador --}}
            <div style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); overflow: hidden;">
                <div style="padding: 16px 20px; border-bottom: 1px solid #f3f4f6; display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                    <h3 style="font-size: 16px; font-weight: 700; color: #111827; margin: 0;">
                        As minhas receitas recentes
                    </h3>
                    <a href="{{ route('recipes.index') }}" style="font-size: 13px; font-weight: 500; color: #2563eb; text-decoration: none;">
                        Ver todas as receitas
                    </a>
                </div>

                @if ($myRecentRecipes->isEmpty())
                    <div style="padding: 28px 20px; text-align: center; color: #6b7280; font-size: 14px;">
                        Ainda não criaste nenhuma receita.
                        <a href="{{ route('recipes.create') }}" style="color: #111827; font-weight: 600; text-decoration: underline; margin-left: 4px;">
                            Criar a primeira receita
                        </a>
                    </div>
                @else
                    @foreach ($myRecentRecipes as $recipe)
                        <div style="padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; {{ ! $loop->last ? 'border-bottom: 1px solid #f3f4f6;' : '' }}">
                            <div style="min-width: 0; flex: 1 1 260px;">
                                <a href="{{ route('recipes.show', $recipe) }}"
                                   style="font-size: 15px; font-weight: 700; color: #111827; text-decoration: none;">
                                    {{ $recipe->title }}
                                </a>
                                <div style="display: flex; align-items: center; gap: 8px; margin-top: 5px; flex-wrap: wrap;">
                                    <span style="background-color: #fef3c7; color: #92400e; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 2px 8px; border-radius: 9999px;">
                                        {{ $recipe->category->name ?? 'Sem categoria' }}
                                    </span>
                                    @if ($recipe->prep_time)
                                        <span style="font-size: 12px; color: #6b7280;">
                                            {{ $recipe->prep_time }} min
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div style="display: flex; align-items: center; gap: 12px; font-size: 13px;">
                                <a href="{{ route('recipes.show', $recipe) }}" style="color: #111827; font-weight: 600; text-decoration: none;">
                                    Ver
                                </a>
                                <a href="{{ route('recipes.edit', $recipe) }}" style="color: #2563eb; font-weight: 500; text-decoration: none;">
                                    Editar
                                </a>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

        </div>
    </div>
</x-app-layout>