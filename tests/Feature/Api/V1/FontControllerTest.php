<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V1;

use App\Models\Font;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class FontControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_index_returns_active_fonts(): void
    {
        Font::factory()->create(['family' => 'Roboto', 'is_active' => true]);
        Font::factory()->create(['family' => 'Inactive', 'is_active' => false]);

        $response = $this->getJson('/api/v1/fonts');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonPath('0.family', 'Roboto');
    }

    public function test_body_fonts_returns_only_body_fonts(): void
    {
        Font::factory()->create(['family' => 'Body', 'is_active' => true, 'is_body_font' => true]);
        Font::factory()->create(['family' => 'Heading', 'is_active' => true, 'is_body_font' => false]);

        $response = $this->getJson('/api/v1/fonts/body');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonPath('0.family', 'Body');
    }

    public function test_heading_fonts_returns_only_heading_fonts(): void
    {
        Font::factory()->create(['family' => 'Heading', 'is_active' => true, 'is_heading_font' => true]);
        Font::factory()->create(['family' => 'Body', 'is_active' => true, 'is_heading_font' => false]);

        $response = $this->getJson('/api/v1/fonts/heading');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonPath('0.family', 'Heading');
    }
}
