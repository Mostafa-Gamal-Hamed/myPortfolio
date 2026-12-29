<?php

namespace App\Models;

class Project extends PortfolioItem
{
    protected $table = 'projects';

    protected $fillable = ['title', 'status', 'summary', 'case_study', 'technologies', 'project_url', 'position', 'published'];

    public function card(): object
    {
        return (object) [
            'id' => $this->id,
            'section' => 'projects',
            'title' => $this->title,
            'label' => $this->status,
            'summary' => $this->summary,
            'body' => $this->case_study,
            'tags' => $this->technologies,
            'url' => $this->project_url,
        ];
    }
}
