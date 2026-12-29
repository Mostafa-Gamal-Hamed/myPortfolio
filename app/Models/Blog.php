<?php

namespace App\Models;

class Blog extends PortfolioItem
{
    protected $table = 'blogs';

    protected $fillable = ['title', 'category', 'excerpt', 'content', 'topics', 'source_url', 'position', 'published'];

    public function card(): object
    {
        return (object) [
            'id' => $this->id,
            'section' => 'blogs',
            'title' => $this->title,
            'label' => $this->category,
            'summary' => $this->excerpt,
            'body' => $this->content,
            'tags' => $this->topics,
            'url' => $this->source_url,
        ];
    }
}
