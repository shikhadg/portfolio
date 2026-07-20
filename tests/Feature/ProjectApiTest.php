<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectApiTest extends TestCase
{
    use RefreshDatabase;

    private function makeProject(array $overrides = []): Project
    {
        return Project::create(array_merge([
            'title'      => 'Medhiwa',
            'slug'       => 'medhiwa',
            'category'   => 'Healthcare Management System',
            'summary'    => 'A healthcare platform.',
            'description' => 'Longer description.',
            'tech'       => ['Laravel', 'MySQL'],
            'year'       => '2024 — Present',
            'icon'       => '🏥',
            'metrics'    => ['20+ APIs'],
            'featured'   => true,
            'sort_order' => 1,
        ], $overrides));
    }

    public function test_health_endpoint_returns_ok(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertJson(['success' => true, 'status' => 'ok']);
    }

    public function test_projects_index_returns_featured_projects(): void
    {
        $this->makeProject();
        $this->makeProject(['title' => 'Hidden', 'slug' => 'hidden', 'featured' => false]);

        $this->getJson('/api/projects')
            ->assertOk()
            ->assertJson(['success' => true, 'count' => 1])
            ->assertJsonFragment(['slug' => 'medhiwa'])
            ->assertJsonMissing(['slug' => 'hidden']);
    }

    public function test_project_can_be_fetched_by_slug(): void
    {
        $this->makeProject();

        $this->getJson('/api/projects/medhiwa')
            ->assertOk()
            ->assertJsonPath('data.slug', 'medhiwa')
            ->assertJsonPath('data.title', 'Medhiwa');
    }

    public function test_unknown_project_returns_404(): void
    {
        $this->getJson('/api/projects/does-not-exist')->assertNotFound();
    }
}
