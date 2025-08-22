<?php

namespace App\Http\Controllers\Api\Blogs;

use App\Http\Controllers\Controller;
use App\Http\Requests\Blogs\NewsStoreRequest;
use App\Http\Requests\Blogs\NewsUpdateRequest;
use App\Http\Resources\Blogs\NewsResource;
use App\Models\Blogs\Categories;
use App\Models\Blogs\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class NewsApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // request page, limit and offset for pagination
        $page = $request->has('page') ? $request->get('page') : 1;
        $limit = $request->has('limitPage') ? $request->get('limitPage') : 10;

        $tahun = $request->has('filter.tahun') ? $request->filter['tahun'] : null;
        $keyword = $request->has('filter.search') ? $request->filter['search'] : null;
        $status = $request->has('filter.status') ? $request->filter['status'] : null;
        $category_id = $request->has('filter.category_id') ? $request->filter['category_id'] : null;

        $orderColumn = $request->order_column ?? 'created_at';
        $orderDirection = $request->order_direction ?? 'desc';

        if (!in_array($orderColumn, ['id', 'title', 'status', 'created_at', 'published_at'])) {
            $orderColumn = 'created_at';
        }
        if (!in_array($orderDirection, ['asc', 'desc'])) {
            $orderDirection = 'desc';
        }

        $news = News::with('category')->orderBy($orderColumn, $orderDirection);

        if ($tahun) {
            $news->whereYear('created_at', $tahun);
        }

        if ($status) {
            $news->where('status', $status);
        }

        if ($category_id) {
            $news->where('category_id', $category_id);
        }

        if ($keyword) {
            $news->where(function ($query) use ($keyword) {
                $query->where('title', 'like', '%' . $keyword . '%')
                    ->orWhere('content', 'like', '%' . $keyword . '%');
            });
        }

        return NewsResource::collection($news->paginate($limit));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response([
            'lists' => [
                'categories' => $this->getCategories(),
                'statuses' => ['draft', 'published', 'archived', 'pending_review'],
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewsStoreRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['status'] = $validatedData['status'] ?? 'draft';
        
        // Handle published_at field
        if (isset($validatedData['published_at']) && !empty($validatedData['published_at'])) {
            // Convert from datetime-local format (Y-m-d\TH:i) to database format
            $validatedData['published_at'] = \Carbon\Carbon::parse($validatedData['published_at'])->format('Y-m-d H:i:s');
        } else {
            // If status is published but no published_at, set to current time
            if ($validatedData['status'] === 'published') {
                $validatedData['published_at'] = now()->format('Y-m-d H:i:s');
            }
        }

        // Create news using model
        $news = News::create($validatedData);

        // Handle featured image upload if exists
        if ($news && $request->hasFile('file_upload')) {
            $news->addMedia($request->file('file_upload'))
                ->usingFileName(Str::uuid()->toString() . '.' . $request->file('file_upload')->getClientOriginalExtension())
                ->toMediaCollection('default_image');
        }

        return response()->json([
            'message' => 'Berita berhasil disimpan',
            'data' => new NewsResource($news)
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(News $news)
    {
        // Load relationships and append media
        $news->load('category');
        
        return new NewsResource($news->append('default_image'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(News $news)
    {
        return response([
            'data' => new NewsResource($news->load('category')->append('default_image')),
            'lists' => [
                'categories' => $this->getCategories(),
                'statuses' => ['draft', 'published', 'archived', 'pending_review'],
            ],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(NewsUpdateRequest $request, News $news)
    {
        $validatedData = $request->validated();
        $validatedData['status'] = $validatedData['status'] ?? 'draft';
        
        // Handle published_at field
        if (isset($validatedData['published_at']) && !empty($validatedData['published_at'])) {
            // Convert from datetime-local format (Y-m-d\TH:i) to database format
            $validatedData['published_at'] = \Carbon\Carbon::parse($validatedData['published_at'])->format('Y-m-d H:i:s');
        } else {
            // If status is published but no published_at, set to current time
            if ($validatedData['status'] === 'published') {
                $validatedData['published_at'] = now()->format('Y-m-d H:i:s');
            }
        }

        // Update news using model
        $news->update($validatedData);

        // Handle default image reupload if exists
        if ($request->hasFile('file_reupload')) {
            $news->clearMediaCollection('default_image');
            $news->addMedia($request->file('file_reupload'))
                ->usingFileName(Str::uuid()->toString() . '.' . $request->file('file_reupload')->getClientOriginalExtension())
                ->toMediaCollection('default_image');
        }

        return response()->json([
            'message' => 'Berita berhasil diperbarui',
            'data' => new NewsResource($news->fresh())
        ]);
    }

    /**
     * Update the status of the specified resource.
     */
    public function updateStatus(Request $request, News $news)
    {
        $request->validate([
            'status' => 'required|in:draft,published,archived,pending_review',
        ]);

        $news->update(['status' => $request->status]);

        return response()->json([
            'message' => 'Status berita berhasil diperbarui',
            'data' => new NewsResource($news)
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(News $news)
    {
        DB::beginTransaction();
        try {
            // Delete all associated media
            $news->clearMediaCollection();

            // Delete the news
            $news->delete();

            DB::commit();

            return response()->json([
                'message' => 'Berita berhasil dihapus.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Terjadi kesalahan saat menghapus berita.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get categories for dropdown
     */
    private function getCategories()
    {
        return Categories::select('name', 'id')->where('is_active', 1)->get();
    }
}
