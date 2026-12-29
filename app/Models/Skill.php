<?php

namespace App\Models;

class Skill extends PortfolioItem
{
    protected $table = 'skills';

    protected $fillable = ['name', 'category', 'description', 'examples', 'related_skills', 'reference_url', 'position', 'published'];

    public function card(): object
    {
        return (object) [
            'id' => $this->id,
            'section' => 'skills',
            'title' => $this->name,
            'label' => $this->category,
            'summary' => $this->description,
            'body' => $this->examples,
            'tags' => $this->related_skills,
            'url' => $this->reference_url,
        ];
    }
}
