<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComplaintCategory extends Model
{
    /** @var list<string> */
    protected $fillable = ['name'];

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return static::query()->orderBy('name')->pluck('name')->all();
    }
}
