<?php

namespace App\Http\Controllers\Blogs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    /**
     * Show the blogs page.
     */
    public function index(Request $request): Response
    {
        // Here you can fetch blogs from the database or any other source
        // For now, we will just return a static response

        return Inertia::render('blogs/category/Index', [
            'blogs' => [], // Replace with actual blogs data
        ]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('blogs/category/Create', [
            'form_type' => 'create',
        ]);
    }

    public function store(Request $request): Response
    {
        // Redirect to index after store - actual store is handled by API
        return redirect()->route('blogs.category.index');
    }

    public function edit(Request $request, int $id): Response
    {
        return Inertia::render('blogs/category/Edit', [
            'form_type' => 'edit',
            'id' => $id,
        ]);
    }

    public function update(Request $request, int $id): Response
    {
        // Redirect to index after update - actual update is handled by API
        return redirect()->route('blogs.category.index');
    }

    public function destroy(Request $request, int $id): Response
    {
        // Delete the category
        return redirect()->route('blogs.category.index');
    }
}
