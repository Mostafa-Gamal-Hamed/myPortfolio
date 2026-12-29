<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    public $timestamps = false;

    protected $fillable = ['name', 'role', 'location', 'intro', 'email', 'github', 'linkedin'];

    public static function owner(): self
    {
        return static::findOrFail(1);
    }
}
