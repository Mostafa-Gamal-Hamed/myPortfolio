<?php

namespace App\Models;

class Certification extends PortfolioItem
{
    protected $table = 'certifications';

    protected $fillable = ['name', 'issuer', 'description', 'highlights', 'skills', 'verification_url', 'position', 'published'];

    public function card(): object
    {
        return (object) [
            'id' => $this->id,
            'section' => 'certifications',
            'title' => $this->name,
            'label' => $this->issuer,
            'summary' => $this->description,
            'body' => $this->highlights,
            'tags' => $this->skills,
            'url' => $this->verification_url,
        ];
    }
}
