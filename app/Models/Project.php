<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A portfolio project rendered on the site and exposed through the JSON API.
 */
class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'summary',
        'description',
        'tech',
        'year',
        'icon',
        'metrics',
        'featured',
        'sort_order',
    ];

    protected $casts = [
        'tech'     => 'array',
        'metrics'  => 'array',
        'featured' => 'boolean',
    ];

    /**
     * Use the slug in route-model binding (e.g. /api/projects/medhiwa).
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Scope: only featured projects, ordered for display.
     */
    public function scopeFeatured($query)
    {
        return $query->where('featured', true)->orderBy('sort_order');
    }

    /**
     * Shape the model for API responses.
     */
    public function toApiArray(): array
    {
        return [
            'title'    => $this->title,
            'slug'     => $this->slug,
            'category' => $this->category,
            'summary'  => $this->summary,
            'tech'     => $this->tech,
            'year'     => $this->year,
            'metrics'  => $this->metrics,
        ];
    }
}
