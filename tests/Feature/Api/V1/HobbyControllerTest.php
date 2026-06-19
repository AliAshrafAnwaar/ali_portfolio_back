<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V1;

use App\Models\Hobby;
use App\Models\HobbyType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class HobbyControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_index_returns_hobby_types_with_active_hobbies(): void
    {
        $type = HobbyType::factory()->create(['slug' => 'sports', 'name_en' => 'Sports']);
        Hobby::factory()->count(2)->create(['hobby_type_id' => $type->id, 'is_active' => true]);
        Hobby::factory()->create(['hobby_type_id' => $type->id, 'is_active' => false]);

        $response = $this->getJson('/api/v1/hobbies');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonPath('0.name_en', 'Sports')
            ->assertJsonCount(2, '0.hobbies');
    }

    public function test_show_returns_specific_hobby_type(): void
    {
        $type = HobbyType::factory()->create(['slug' => 'music', 'name_en' => 'Music']);
        Hobby::factory()->create(['hobby_type_id' => $type->id, 'is_active' => true]);

        $response = $this->getJson('/api/v1/hobbies/music');

        $response->assertStatus(200)
            ->assertJsonPath('data.name_en', 'Music');
    }

    public function test_show_returns_404_for_missing_slug(): void
    {
        $response = $this->getJson('/api/v1/hobbies/nonexistent');

        $response->assertStatus(404)
            ->assertJsonStructure(['error' => ['message', 'status']]);
    }
}
