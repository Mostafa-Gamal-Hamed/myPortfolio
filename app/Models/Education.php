<?php

namespace App\Models;

class Education extends PortfolioItem
{
    protected $table = 'education';

    protected $fillable = ['degree', 'period', 'institution', 'details', 'subjects', 'institution_url', 'position', 'published'];

    public function card(): object
    {
        return (object) [
            'id' => $this->id,
            'section' => 'education',
            'title' => $this->degree,
            'label' => $this->period,
            'summary' => $this->institution,
            'body' => $this->details,
            'tags' => $this->subjects,
            'url' => $this->institution_url,
        ];
    }
}
