<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;
use App\Models\Category;
use App\Models\Recipe;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('recipes.index');
});

Route::get('/dashboard', function () {
    $userId = Auth::id();

    $myRecipesCount = Recipe::where('user_id', $userId)->count();
    $totalRecipesCount = Recipe::count();
    $categoriesCount = Category::count();

    $myRecentRecipes = Recipe::with('category')
        ->where('user_id', $userId)
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'myRecipesCount',
        'totalRecipesCount',
        'categoriesCount',
        'myRecentRecipes'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');
Route::get('/contacto', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contacto', [ContactController::class, 'send'])->name('contact.send');

Route::middleware('auth')->group(function () {
    Route::get('/recipes/create', [RecipeController::class, 'create'])->name('recipes.create');
    Route::post('/recipes', [RecipeController::class, 'store'])->name('recipes.store');
    Route::get('/recipes/{recipe}/edit', [RecipeController::class, 'edit'])->name('recipes.edit');
    Route::put('/recipes/{recipe}', [RecipeController::class, 'update'])->name('recipes.update');
    Route::delete('/recipes/{recipe}', [RecipeController::class, 'destroy'])->name('recipes.destroy');

    Route::resource('categories', CategoryController::class)->except(['show']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');

require __DIR__.'/auth.php';