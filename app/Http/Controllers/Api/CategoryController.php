<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return Category::query()->paginate();
    }

    public function store(Request $request)
    { /* Implementar validação e criação. */
    }

    public function show(Category $category)
    {
        return $category->load('tasks');
    }

    public function update(Request $request, Category $category)
    { /* Implementar validação e atualização. */
    }

    public function destroy(Category $category)
    { /* Implementar exclusão. */
    }
}
