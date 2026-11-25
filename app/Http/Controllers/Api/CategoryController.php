<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;

use Illuminate\Support\Facades\Cache;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = collect(Cache::remember('api.categories', 3600, fn () =>
            Category::withCount([
                'posts' => fn ($q) => $q->where('status', 'published'),
            ])->orderBy('name')->get()->map->toArray()->all()
        ))->map(fn ($c) => (object) $c);

        return CategoryResource::collection($categories);
    }
}

