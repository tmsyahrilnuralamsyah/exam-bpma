<?php

namespace App\Http\Controllers\Blogs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NewsController extends Controller
{
    /**
     * Display a listing of the news.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('blogs/news/Index', [
            'form_type' => 'index',
        ]);
    }

    /**
     * Show the form for creating a new news.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('blogs/news/Create', [
            'form_type' => 'create',
        ]);
    }

    /**
     * Store a newly created news in storage.
     */
    public function store(Request $request): Response
    {
        // Redirect to index after store - actual store is handled by API
        return redirect()->route('blogs.news.index');
    }

    /**
     * Show the form for editing the specified news.
     */
    public function edit(Request $request, int $id): Response
    {
        return Inertia::render('blogs/news/Edit', [
            'form_type' => 'edit',
            'id' => $id,
        ]);
    }

    /**
     * Display the specified news.
     */
    public function show(Request $request, int $id): Response
    {
        return Inertia::render('blogs/news/Show', [
            'id' => $id,
        ]);
    }

    /**
     * Update the specified news in storage.
     */
    public function update(Request $request, int $id): Response
    {
        // Redirect to index after update - actual update is handled by API
        return redirect()->route('blogs.news.index');
    }

    /**
     * Remove the specified news from storage.
     */
    public function destroy(Request $request, int $id): Response
    {
        // Redirect to index after destroy - actual destroy is handled by API
        return redirect()->route('blogs.news.index');
    }
}
