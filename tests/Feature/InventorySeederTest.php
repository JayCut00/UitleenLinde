<?php

namespace Tests\Feature;

use App\Enums\ToolStatus;
use App\Models\Accessory;
use App\Models\Category;
use App\Models\Tool;
use Database\Seeders\InventorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventorySeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_seeds_the_inventory_with_working_relations(): void
    {
        $this->seed(InventorySeeder::class);

        $this->assertSame(5, Category::count());
        $this->assertSame(17, Tool::count());
        $this->assertSame(5, Category::firstWhere('name', 'Boren en zagen')->tools()->count());

        $tool = Tool::firstWhere('sticker_number', 'L-010');
        $this->assertSame('Schoonmaken', $tool->category->name);
        $this->assertSame(['Lans' => 1, 'Opzetstuk' => 3], $tool->accessories->pluck('quantity', 'name')->all());
        $this->assertTrue($tool->accessories->first()->tool->is($tool));

        $this->assertSame(
            ['L-004', 'L-010'],
            Tool::where('loan_period_days', 3)->orderBy('sticker_number')->pluck('sticker_number')->all(),
        );
    }

    public function test_seeding_again_keeps_changes_and_adds_no_duplicates(): void
    {
        $this->seed(InventorySeeder::class);
        $accessories = Accessory::count();
        Tool::firstWhere('sticker_number', 'L-001')->update(['status' => ToolStatus::Kapot]);

        $this->seed(InventorySeeder::class);

        $this->assertSame(17, Tool::count());
        $this->assertSame($accessories, Accessory::count());
        $this->assertSame(ToolStatus::Kapot, Tool::firstWhere('sticker_number', 'L-001')->status);
    }
}
