<?php

namespace App\Http\Resources\Blogs;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NewsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id'                => $this->id,
            'uuid'              => $this->uuid,
            'title'             => $this->title,
            'excerpt'           => $this->excerpt,
            'content'           => $this->content,
            'slug'              => $this->slug,
            'type'              => $this->type,
            'is_featured'       => $this->is_featured,
            'category_id'       => $this->category_id,
            'category'          => [
                                        'id'            => $this->category->id,
                                        'name'          => $this->category->name,
                                        'description'   => $this->category->description,
                                        'is_active'     => $this->category->is_active,
                                    ],
            'tags_inline'       => $this->tags,
            'status'            => $this->status,
            'created_at'        => $this->created_at->toDateTimeString(),
        ];

        if ($this->published_at) {
            $data['published_at'] = Carbon::parse($this->published_at)->toDateTimeString();
        }

        // Featured image logic - use the accessor method
        if ($this->default_image) {
            $data['default_image'] = $this->default_image;
        }

        return $data;
    }
}
