<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * @var CategoryService The category service instance
     */
    protected $categoryService;

    /**
     * Create a new CategoryController instance.
     *
     * @param CategoryService $categoryService The category service
     */
    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    /**
     * Display news by category.
     */
    public function show(Category $category)
    {
        // Use the category service to get news by category
        $news = $this->categoryService->getNewsByCategory($category);

        return view('categories.show', compact('category', 'news'));
    }
}