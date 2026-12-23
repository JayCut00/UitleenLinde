<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Tool;
use App\Models\User;
use Database\Seeders\InventorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ToolStoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(InventorySeeder::class);
        Storage::fake('product_photos');
    }

    /** @return array<string, mixed> */
    private function validTool(array $overrides = []): array
    {
        return [
            'category_id' => Category::firstWhere('name', 'Tuin')->id,
            'name' => 'Grasmaaier',
            'description' => 'Benzinemaaier Honda',
            'loan_period_days' => 7,
            'status' => 'in_orde',
            ...$overrides,
        ];
    }

    public function test_a_volunteer_can_add_a_tool_and_gets_the_next_sticker_number(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/api/tools', $this->validTool(['safety_warning' => 'Draag dichte schoenen']))
            ->assertCreated()
            ->assertJsonPath('sticker_number', 'L-018')
            ->assertJsonPath('name', 'Grasmaaier')
            ->assertJsonPath('category.name', 'Tuin')
            ->assertJsonPath('status_label', 'Beschikbaar');

        $this->assertDatabaseHas('tools', [
            'sticker_number' => 'L-018',
            'loan_period_days' => 7,
            'safety_warning' => 'Draag dichte schoenen',
            'photo_path' => null,
        ]);
    }

    public function test_a_photo_is_stored_with_the_tool(): void
    {
        // Een echte foto in plaats van UploadedFile::fake()->image(), want die heeft de GD-extensie nodig.
        $photo = new UploadedFile(public_path('product_photos/waterpas.jpg'), 'maaier.jpg', 'image/jpeg', null, true);

        $response = $this->actingAs(User::factory()->create())
            ->post('/api/tools', $this->validTool(['photo' => $photo]), ['Accept' => 'application/json'])
            ->assertCreated();

        $path = $response->json('photo_path');
        $this->assertStringStartsWith('product_photos/', $path);
        Storage::disk('product_photos')->assertExists(substr($path, strlen('product_photos/')));
    }

    public function test_a_guest_cannot_add_a_tool(): void
    {
        $this->postJson('/api/tools', $this->validTool())->assertUnauthorized();

        $this->assertSame(17, Tool::count());
    }

    public function test_invalid_input_is_refused(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/api/tools', $this->validTool([
                'category_id' => 999,
                'name' => '',
                'loan_period_days' => 0,
                'status' => 'zoek',
            ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['category_id', 'name', 'loan_period_days', 'status']);

        $this->assertSame(17, Tool::count());
    }

    public function test_texts_longer_than_the_maximum_are_refused(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/api/tools', $this->validTool([
                'name' => str_repeat('a', Tool::MAX_NAME_LENGTH + 1),
                'description' => str_repeat('a', Tool::MAX_DESCRIPTION_LENGTH + 1),
                'safety_warning' => str_repeat('a', Tool::MAX_SAFETY_WARNING_LENGTH + 1),
                'loan_period_days' => Tool::MAX_LOAN_PERIOD_DAYS + 1,
            ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'description', 'safety_warning', 'loan_period_days']);
    }

    public function test_texts_of_exactly_the_maximum_are_accepted(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/api/tools', $this->validTool([
                'name' => str_repeat('a', Tool::MAX_NAME_LENGTH),
                'description' => str_repeat('a', Tool::MAX_DESCRIPTION_LENGTH),
                'safety_warning' => str_repeat('a', Tool::MAX_SAFETY_WARNING_LENGTH),
            ]))
            ->assertCreated();
    }

    public function test_a_volunteer_can_update_a_tool(): void
    {
        $tool = Tool::firstWhere('sticker_number', 'L-004');

        // Zoals het formulier het verstuurt: POST met _method=PUT, zodat er ook een foto mee kan.
        $this->actingAs(User::factory()->create())
            ->postJson("/api/tools/{$tool->id}", $this->validTool([
                '_method' => 'PUT',
                'name' => 'Tegelzaag groot',
                'status' => 'kapot',
                'safety_warning' => '',
            ]))
            ->assertOk()
            ->assertJsonPath('name', 'Tegelzaag groot')
            ->assertJsonPath('status_label', 'Kapot')
            ->assertJsonPath('category.name', 'Tuin');

        $tool->refresh();
        $this->assertSame('L-004', $tool->sticker_number);
        $this->assertNull($tool->safety_warning);
        $this->assertSame('product_photos/tegelzaag.jpg', $tool->photo_path);
    }

    public function test_a_guest_cannot_update_a_tool(): void
    {
        $tool = Tool::firstWhere('sticker_number', 'L-004');

        $this->putJson("/api/tools/{$tool->id}", $this->validTool())->assertUnauthorized();

        $this->assertSame('Tegelzaag', $tool->fresh()->name);
    }

    public function test_categories_are_listed_for_the_form(): void
    {
        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonCount(5)
            ->assertJsonPath('0.name', 'Boren en zagen');
    }
}
