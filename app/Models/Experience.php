<?php

namespace App\Models;

class Experience extends PortfolioItem
{
    protected $table = 'experience';

    protected $fillable = ['job_title', 'period', 'company', 'responsibilities', 'tools', 'company_url', 'position', 'published'];

    public function card(): object
    {
        return (object) [
            'id' => $this->id,
            'section' => 'experience',
            'title' => $this->job_title,
            'label' => $this->period,
            'summary' => $this->company,
            'body' => $this->responsibilities,
            'tags' => $this->tools,
            'url' => $this->company_url,
        ];
    }
}
