<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px;">
            <h2 style="font-size: 20px; font-weight: 600; color: #1f2937; margin: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                Editar Receita: {{ $recipe->title }}
            </h2>
            <a href="{{ route('recipes.index') }}"
               style="padding: 8px 14px; border-radius: 8px; background-color: #e5e7eb; color: #1f2937; font-size: 13px; font-weight: 500; text-decoration: none; white-space: nowrap;">
                Voltar
            </a>
        </div>
    </x-slot>

    <div style="padding: 24px 0;">
        <div style="max-width: 1020px; margin: 0 auto; padding: 0 16px;">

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

            <form method="POST" action="{{ route('recipes.update', $recipe) }}" enctype="multipart/form-data"
                  style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; flex-direction: column; gap: 20px;">
                @csrf
                @method('PUT')

                <div style="padding-bottom: 14px; border-bottom: 1px solid #f3f4f6; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                    <div>
                        <span style="background-color: #fef3c7; color: #92400e; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 3px 10px; border-radius: 9999px;">
                            A editar
                        </span>
                        <h1 style="font-size: 20px; font-weight: 700; color: #111827; margin: 6px 0 0 0;">
                            {{ $recipe->title }}
                        </h1>
                    </div>

                    @if ($recipe->image_url)
                        <div style="width: 140px; height: 90px; flex-shrink: 0; overflow: hidden; border-radius: 10px; border: 1px solid #e5e7eb; background-color: #f9fafb;">
                            <img src="{{ $recipe->image_url }}"
                                 alt="{{ $recipe->title }}"
                                 style="width: 100%; height: 100%; object-fit: cover; display: block;">
                        </div>
                    @endif
                </div>

                <div>
                    <label for="title" style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                        Título *
                    </label>
                    <input type="text" id="title" name="title"
                           value="{{ old('title', $recipe->title) }}" required
                           style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; background-color: #ffffff;">
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px;">
                    <div>
                        <label for="category_id" style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                            Categoria *
                        </label>
                        <select id="category_id" name="category_id" required
                                style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; background-color: #ffffff;">
                            <option value="">Seleciona uma categoria</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(old('category_id', $recipe->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="prep_time" style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                            Tempo de preparação (min)
                        </label>
                        <input type="number" id="prep_time" name="prep_time" min="1"
                               value="{{ old('prep_time', $recipe->prep_time) }}"
                               style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; background-color: #ffffff;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px;">
                    <div>
                        <label for="image_file" style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                            Substituir fotografia (JPG, PNG, WEBP — máx. 2 MB)
                        </label>
                        <input type="file" id="image_file" name="image_file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                               style="width: 100%; box-sizing: border-box; padding: 8px 10px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 13px; color: #111827; background-color: #ffffff;">
                    </div>

                    <div>
                        <label for="image_url" style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                            URL da imagem (opcional)
                        </label>
                        <input type="url" id="image_url" name="image_url"
                               value="{{ old('image_url', $recipe->image_url) }}"
                               placeholder="https://..."
                               style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #111827; background-color: #ffffff;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 18px;">
                    <div style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 12px; padding: 14px;">
                        <label for="ingredients" style="display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #111827; margin-bottom: 8px;">
                            Ingredientes *
                        </label>
                        <textarea id="ingredients" name="ingredients" rows="7" required
                                  style="width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; line-height: 1.55; color: #111827; background-color: #ffffff;">{{ old('ingredients', $recipe->ingredients) }}</textarea>
                    </div>

                    <div style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 12px; padding: 14px;">
                        <label for="instructions" style="display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #111827; margin-bottom: 8px;">
                            Modo de preparação *
                        </label>
                        <textarea id="instructions" name="instructions" rows="7" required
                                  style="width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; line-height: 1.55; color: #111827; background-color: #ffffff;">{{ old('instructions', $recipe->instructions) }}</textarea>
                    </div>
                </div>

                <div style="padding-top: 14px; border-top: 1px solid #f3f4f6; display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                    <a href="{{ route('recipes.show', $recipe) }}"
                       style="padding: 9px 16px; background-color: #f3f4f6; color: #374151; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 13px; font-weight: 500; text-decoration: none;">
                        Cancelar
                    </a>
                    <button type="submit"
                            style="padding: 9px 18px; background-color: #1f2937; color: #ffffff; border: none; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
                        Atualizar Receita
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>