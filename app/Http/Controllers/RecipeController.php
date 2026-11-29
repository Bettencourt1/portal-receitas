<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecipeController
{
    public function index(Request $request)
    {
        $query = Recipe::with(['category', 'user']);

        if ($request->boolean('mine') && Auth::check()) {
            $query->where('user_id', Auth::id());
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('ingredients', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'title_asc' => $query->orderBy('title', 'asc'),
            'title_desc' => $query->orderBy('title', 'desc'),
            'prep_asc' => $query->orderBy('prep_time', 'asc'),
            'prep_desc' => $query->orderBy('prep_time', 'desc'),
            default => $query->latest(),
        };

        $recipes = $query->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $featuredRecipe = Recipe::with(['category', 'user'])->inRandomOrder()->first();

        return view('recipes.index', compact('recipes', 'categories', 'featuredRecipe'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('recipes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->rules(),
            $this->messages()
        );

        $validated['user_id'] = Auth::id();

        Recipe::create($validated);

        return redirect()->route('recipes.index')
            ->with('success', 'Receita criada com sucesso!');
    }

    public function show(Recipe $recipe)
    {
        $recipe->load(['category', 'user']);

        $featuredRecipe = Recipe::with(['category', 'user'])
            ->where('id', '!=', $recipe->id)
            ->inRandomOrder()
            ->first() ?? $recipe;

        return view('recipes.show', compact('recipe', 'featuredRecipe'));
    }

    public function edit(Recipe $recipe)
    {
        $user = Auth::user();
        abort_unless($user && ($recipe->user_id === $user->id || $user->is_admin), 403);

        $categories = Category::orderBy('name')->get();

        return view('recipes.edit', compact('recipe', 'categories'));
    }

    public function update(Request $request, Recipe $recipe)
    {
        $user = Auth::user();
        abort_unless($user && ($recipe->user_id === $user->id || $user->is_admin), 403);

        $validated = $request->validate(
            $this->rules(),
            $this->messages()
        );

        $recipe->update($validated);

        return redirect()->route('recipes.index')
            ->with('success', 'Receita atualizada com sucesso!');
    }

    public function destroy(Recipe $recipe)
    {
        $user = Auth::user();
        abort_unless($user && ($recipe->user_id === $user->id || $user->is_admin), 403);

        $recipe->delete();

        return redirect()->route('recipes.index')
            ->with('success', 'Receita removida com sucesso!');
    }

    private function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'ingredients' => ['required', 'string', 'min:10'],
            'instructions' => ['required', 'string', 'min:10'],
            'prep_time' => ['nullable', 'integer', 'min:1', 'max:1440'],
            'image_url' => ['nullable', 'url', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'category_id.required' => 'Seleciona uma categoria para a receita.',
            'category_id.exists' => 'A categoria selecionada não é válida.',
            'title.required' => 'O título da receita é obrigatório.',
            'title.min' => 'O título deve ter pelo menos :min caracteres.',
            'title.max' => 'O título não pode exceder :max caracteres.',
            'ingredients.required' => 'Os ingredientes são obrigatórios.',
            'ingredients.min' => 'Indica pelo menos :min caracteres nos ingredientes.',
            'instructions.required' => 'O modo de preparação é obrigatório.',
            'instructions.min' => 'O modo de preparação deve ter pelo menos :min caracteres.',
            'prep_time.integer' => 'O tempo de preparação deve ser um número inteiro (em minutos).',
            'prep_time.min' => 'O tempo de preparação deve ser de pelo menos :min minuto.',
            'prep_time.max' => 'O tempo de preparação não pode exceder :max minutos.',
            'image_url.url' => 'Introduz um URL de imagem válido (ex.: https://...).',
            'image_url.max' => 'O URL da imagem é demasiado longo.',
        ];
    }
}