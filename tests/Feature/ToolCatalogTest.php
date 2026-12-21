<?php

namespace Tests\Feature;

use App\Enums\ToolStatus;
use App\Models\Tool;
use Database\Seeders\InventorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ToolCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_sees_all_tools_with_the_fields_the_catalog_needs(): void
    {
        $this->seed(InventorySeeder::class);

        $this->assertGuest();
        $this->getJson('/api/tools')
            ->assertOk()
            ->assertJsonCount(17)
            ->assertJsonStructure([
                '*' => ['id', 'name', 'photo_path', 'status', 'status_label', 'category' => ['id', 'name']],
            ])
            ->assertJsonFragment(['sticker_number' => 'L-010', 'name' => 'Hogedrukreiniger'])
            ->assertJsonFragment(['name' => 'Schoonmaken']);
    }

    public function test_tools_are_sorted_by_name(): void
    {
        $this->seed(InventorySeeder::class);

        $names = $this->getJson('/api/tools')->assertOk()->json('*.name');

        $this->assertCount(17, $names);
        $this->assertSame('3-treden-trap', $names[0]);
        $this->assertSame('Waterpas', $names[16]);
        $this->assertSame(collect($names)->sort()->values()->all(), $names);
    }

    public function test_each_status_has_a_readable_label(): void
    {
        $this->seed(InventorySeeder::class);
        Tool::firstWhere('sticker_number', 'L-002')->update(['status' => ToolStatus::Kapot]);
        Tool::firstWhere('sticker_number', 'L-003')->update(['status' => ToolStatus::InReparatie]);

        $tools = $this->getJson('/api/tools')->assertOk()->collect()->keyBy('sticker_number');

        $this->assertSame(['in_orde', 'Beschikbaar'], [$tools['L-001']['status'], $tools['L-001']['status_label']]);
        $this->assertSame(['kapot', 'Kapot'], [$tools['L-002']['status'], $tools['L-002']['status_label']]);
        $this->assertSame(['in_reparatie', 'In reparatie'], [$tools['L-003']['status'], $tools['L-003']['status_label']]);
    }

    public function test_every_photo_in_the_catalog_exists(): void
    {
        $this->seed(InventorySeeder::class);

        foreach ($this->getJson('/api/tools')->assertOk()->json() as $tool) {
            $this->assertNotNull($tool['photo_path'], "{$tool['sticker_number']} heeft geen foto");
            $this->assertFileExists(public_path($tool['photo_path']));
        }
    }

    public function test_an_empty_inventory_returns_an_empty_list(): void
    {
        $this->getJson('/api/tools')->assertOk()->assertExactJson([]);
    }
}
