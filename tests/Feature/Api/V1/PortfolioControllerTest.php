<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V1;

use App\Models\Experience;
use App\Models\Profile;
use App\Models\ProfileTag;
use App\Models\Project;
use App\Models\SkillCategory;
use App\Models\SkillTag;
use App\Models\Stat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PortfolioControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_index_returns_full_portfolio(): void
    {
        $profile = Profile::factory()->create(['is_active' => true]);
        Stat::factory()->count(2)->create(['profile_id' => $profile->id]);
        ProfileTag::factory()->count(2)->create(['profile_id' => $profile->id]);

        $skillCategory = SkillCategory::factory()->create();
        SkillTag::factory()->count(3)->create(['skill_category_id' => $skillCategory->id]);

        Project::factory()->count(2)->create();
        Experience::factory()->count(2)->create();

        $response = $this->getJson('/api/v1/portfolio');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'profile' => ['name', 'role', 'location'],
                'skills' => [['category_key', 'tags']],
                'projects' => [['slug', 'name']],
                'experience' => [['company', 'period', 'role']],
            ]);
    }

    public function test_profile_returns_active_profile(): void
    {
        Profile::factory()->create(['is_active' => true, 'name' => 'Ali']);

        $response = $this->getJson('/api/v1/profile');

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Ali');
    }

    public function test_profile_returns_404_when_no_active_profile(): void
    {
        $response = $this->getJson('/api/v1/profile');

        $response->assertStatus(404)
            ->assertJsonStructure(['error' => ['message', 'status']]);
    }

    public function test_skills_returns_categories_with_tags(): void
    {
        $category = SkillCategory::factory()->create(['name_en' => 'Backend']);
        SkillTag::factory()->count(2)->create(['skill_category_id' => $category->id]);

        $response = $this->getJson('/api/v1/skills');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonPath('0.name_en', 'Backend');
    }

    public function test_projects_returns_projects(): void
    {
        Project::factory()->count(2)->create();

        $response = $this->getJson('/api/v1/projects');

        $response->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_experience_returns_ordered_experience(): void
    {
        Experience::factory()->create(['company' => 'A', 'sort_order' => 2]);
        Experience::factory()->create(['company' => 'B', 'sort_order' => 1]);

        $response = $this->getJson('/api/v1/experience');

        $response->assertStatus(200)
            ->assertJsonPath('0.company', 'B')
            ->assertJsonPath('1.company', 'A');
    }

    public function test_profile_endpoint_returns_cached_profile(): void
    {
        Profile::factory()->create(['is_active' => true, 'name' => 'Cached Ali']);

        $response = $this->getJson('/api/v1/profile');
        $response->assertStatus(200)->assertJsonPath('data.name', 'Cached Ali');
    }
}
