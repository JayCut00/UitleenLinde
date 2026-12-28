<?php

namespace Tests\Feature;

use App\Models\Tool;
use Database\Seeders\InventorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ToolDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_gets_the_requested_tool(): void
    {
        $this->seed(InventorySeeder::class);
        $tool = Tool::firstWhere('sticker_number', 'L-010');

        $this->assertGuest();
        $this->getJson("/api/tools/{$tool->id}")
            ->assertOk()
            ->assertJsonPath('id', $tool->id)
            ->assertJsonPath('sticker_number', 'L-010')
            ->assertJsonPath('name', 'Hogedrukreiniger')
            ->assertJsonPath('status', 'in_orde')
            ->assertJsonPath('status_label', 'Beschikbaar')
            ->assertJsonPath('category.id', $tool->category_id)
            ->assertJsonPath('category.name', 'Schoonmaken');
    }

    public function test_a_guest_gets_the_accessories_of_a_tool(): void
    {
        $this->seed(InventorySeeder::class);
        $tool = Tool::firstWhere('sticker_number', 'L-010');

        $this->getJson("/api/tools/{$tool->id}/accessories")
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonPath('0.name', 'Lans')
            ->assertJsonPath('0.quantity', 1)
            ->assertJsonPath('1.name', 'Opzetstuk')
            ->assertJsonPath('1.quantity', 3);
    }

    public function test_an_unknown_tool_returns_404(): void
    {
        $this->seed(InventorySeeder::class);
        $this->assertNull(Tool::find(999));

        $this->getJson('/api/tools/999')->assertNotFound();
    }
}
