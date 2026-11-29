<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController
{
    public function index()
    {
        $this->authorizeAdmin();

        $categories = Category::withCount('recipes')
            ->orderBy('name')
            ->paginate(10);

        return view('categories.index', compact('categories'));
    }

    public function show(Category $category)
    {
        $recipes = $category->recipes()
            ->with('user')
            ->latest()
            ->paginate(9);

        return view('categories.show', compact('category', 'recipes'));
    }

    public function create()
    {
        $this->authorizeAdmin();

        return view('categories.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'min:2', 'max:255', 'unique:categories,name'],
                'description' => ['nullable', 'string', 'max:1000'],
            ],
            $this->messages()
        );

        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Categoria criada com sucesso!');
    }

    public function edit(Category $category)
    {
        $this->authorizeAdmin();

        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $this->authorizeAdmin();

        $validated = $request->validate(
            [
                'name' => [
                    'required',
                    'string',
                    'min:2',
                    'max:255',
                    Rule::unique('categories', 'name')->ignore($category->id),
                ],
                'description' => ['nullable', 'string', 'max:1000'],
            ],
            $this->messages()
        );

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Categoria atualizada com sucesso!');
    }

    public function destroy(Category $category)
    {
        $this->authorizeAdmin();

        if ($category->recipes()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Não é possível apagar esta categoria porque tem receitas associadas.');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Categoria removida com sucesso!');
    }

    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()?->is_admin, 403, 'Apenas administradores podem gerir categorias.');
    }

    private function messages(): array
    {
        return [
            'name.required' => 'O nome da categoria é obrigatório.',
            'name.min' => 'O nome da categoria deve ter pelo menos :min caracteres.',
            'name.max' => 'O nome da categoria não pode exceder :max caracteres.',
            'name.unique' => 'Já existe uma categoria com este nome.',
            'description.max' => 'A descrição não pode exceder :max caracteres.',
        ];
    }
}