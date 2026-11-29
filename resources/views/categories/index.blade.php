<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px;">
            <h2 style="font-size: 20px; font-weight: 600; color: #1f2937; margin: 0;">
                Categorias
            </h2>
            @if (auth()->user()?->is_admin)
                <a href="{{ route('categories.create') }}"
                   style="padding: 8px 16px; background-color: #1f2937; color: #ffffff; font-size: 13px; font-weight: 600; border-radius: 8px; text-decoration: none; white-space: nowrap;">
                    + Nova Categoria
                </a>
            @endif
        </div>
    </x-slot>

    <div style="padding: 24px 0;">
        <div style="max-width: 1020px; margin: 0 auto; padding: 0 16px; display: flex; flex-direction: column; gap: 18px;">

            @if (session('success'))
                <div style="padding: 12px 16px; background-color: #dcfce7; border: 1px solid #86efac; color: #166534; border-radius: 10px; font-size: 14px; font-weight: 500;">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div style="padding: 12px 16px; background-color: #fef2f2; border: 1px solid #fecaca; color: #991b1b; border-radius: 10px; font-size: 14px; font-weight: 500;">
                    {{ session('error') }}
                </div>
            @endif

            @if ($categories->isEmpty())
                <div style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 32px; text-align: center; color: #6b7280; font-size: 14px;">
                    Ainda não existem categorias registadas.
                </div>
            @else
                <div style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); overflow: hidden;">
                    @foreach ($categories as $category)
                        <div style="padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; {{ ! $loop->last ? 'border-bottom: 1px solid #f3f4f6;' : '' }}">
                            <div style="flex: 1 1 320px; min-width: 0;">
                                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <h3 style="font-size: 16px; font-weight: 700; color: #111827; margin: 0;">
                                        <a href="{{ route('categories.show', $category) }}" style="color: inherit; text-decoration: none;">
                                            {{ $category->name }}
                                        </a>
                                    </h3>
                                    <span style="background-color: #fef3c7; color: #92400e; font-size: 11px; font-weight: 700; padding: 2px 9px; border-radius: 9999px;">
                                        {{ $category->recipes_count }} {{ $category->recipes_count === 1 ? 'receita' : 'receitas' }}
                                    </span>
                                </div>

                                @if ($category->description)
                                    <p style="font-size: 13px; color: #6b7280; margin: 6px 0 0 0; line-height: 1.45;">
                                        {{ $category->description }}
                                    </p>
                                @endif
                            </div>

                            <div style="display: flex; align-items: center; gap: 12px; font-size: 13px;">
                                <a href="{{ route('categories.show', $category) }}"
                                   style="color: #111827; font-weight: 600; text-decoration: none;">
                                    Ver categoria →
                                </a>

                                @if (auth()->user()?->is_admin)
                                    <a href="{{ route('categories.edit', $category) }}"
                                       style="color: #2563eb; font-weight: 500; text-decoration: none;">
                                        Editar
                                    </a>

                                    <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                          style="display: inline-block; margin: 0;"
                                          onsubmit="return confirm('Tens a certeza que queres apagar esta categoria?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                style="background: none; border: none; padding: 0; color: #dc2626; font-weight: 500; font-size: 13px; cursor: pointer;">
                                            Apagar
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>
                    {{ $categories->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>