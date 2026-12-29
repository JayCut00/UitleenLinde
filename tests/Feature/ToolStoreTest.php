<?php

namespace Tests\Feature;

use App\Enums\UserRole;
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

    private function volunteer(): User
    {
        return User::factory()->create(['role' => UserRole::Vrijwilliger]);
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
        $this->actingAs($this->volunteer())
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
        $photo = new UploadedFile(public_path('product_photos/waterpas.jpg'), 'maaier.jpg', 'image/jpeg', null, true);

        $response = $this->actingAs($this->volunteer())
            ->post('/api/tools', $this->validTool(['photo' => $photo]), ['Accept' => 'application/json'])
            ->assertCreated();

        $path = $response->json('photo_path');
        $this->assertStringStartsWith('product_photos/uploads/', $path);
        Storage::disk('product_photos')->assertExists(substr($path, strlen('product_photos/uploads/')));
    }

    public function test_a_guest_cannot_add_a_tool(): void
    {
        $this->postJson('/api/tools', $this->validTool())->assertUnauthorized();

        $this->assertSame(17, Tool::count());
    }

    public function test_invalid_input_is_refused(): void
    {
        $this->actingAs($this->volunteer())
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
        $this->actingAs($this->volunteer())
            ->postJson('/api/tools', $this->validTool([
                'name' => str_repeat('a', Tool::MAX_NAME_LENGTH + 1),
                'description' => str_repeat('a', Tool::MAX_DESCRIPTION_LENGTH + 1),
                'safety_warning' => str_repeat('a', Tool::MAX_SAFETY_WARNING_LENGTH + 1),
                'loan_period_days' => Tool::MAX_LOAN_PERIOD_DAYS + 1,
            ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'description', 'safety_warning', 'loan_period_days']);
    }

    public function test_the_loan_period_is_at_most_30_days(): void
    {
        $this->actingAs($this->volunteer());

        $this->postJson('/api/tools', $this->validTool(['loan_period_days' => 30]))
            ->assertCreated()
            ->assertJsonPath('loan_period_days', 30);

        $this->postJson('/api/tools', $this->validTool(['loan_period_days' => 31]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('loan_period_days');
    }

    public function test_texts_of_exactly_the_maximum_are_accepted(): void
    {
        $this->actingAs($this->volunteer())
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

        $this->actingAs($this->volunteer())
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

    public function test_a_replaced_uploaded_photo_is_deleted(): void
    {
        $this->actingAs($this->volunteer());
        $disk = Storage::disk('product_photos');

        $old = $this->post('/api/tools', $this->validTool(['photo' => $this->photo()]), ['Accept' => 'application/json'])
            ->assertCreated()
            ->json();
        $oldFile = basename($old['photo_path']);
        $disk->assertExists($oldFile);

        $new = $this->post("/api/tools/{$old['id']}", $this->validTool(['_method' => 'PUT', 'photo' => $this->photo()]), ['Accept' => 'application/json'])
            ->assertOk()
            ->json();

        $disk->assertMissing($oldFile);
        $disk->assertExists(basename($new['photo_path']));
    }

    public function test_an_uploaded_photo_stays_when_no_new_photo_is_chosen(): void
    {
        $this->actingAs($this->volunteer());

        $tool = $this->post('/api/tools', $this->validTool(['photo' => $this->photo()]), ['Accept' => 'application/json'])
            ->json();

        $this->postJson("/api/tools/{$tool['id']}", $this->validTool(['_method' => 'PUT', 'name' => 'Andere naam']))
            ->assertOk()
            ->assertJsonPath('photo_path', $tool['photo_path']);

        Storage::disk('product_photos')->assertExists(basename($tool['photo_path']));
    }

    public function test_a_replaced_seeder_photo_is_kept(): void
    {
        $tool = Tool::firstWhere('sticker_number', 'L-001');
        $seederPhoto = public_path($tool->photo_path);

        $this->actingAs($this->volunteer())
            ->post("/api/tools/{$tool->id}", $this->validTool(['_method' => 'PUT', 'photo' => $this->photo()]), ['Accept' => 'application/json'])
            ->assertOk();

        $this->assertFileExists($seederPhoto);
        $this->assertSame('product_photos/boormachine.jpg', Tool::firstWhere('sticker_number', 'L-002')->photo_path);
    }

    private function photo(): UploadedFile
    {
        return new UploadedFile(public_path('product_photos/waterpas.jpg'), 'foto.jpg', 'image/jpeg', null, true);
    }

    public function test_a_deleted_tool_can_be_restored(): void
    {
        $tool = Tool::firstWhere('sticker_number', 'L-004');
        $this->actingAs($this->volunteer());

        $this->deleteJson("/api/tools/{$tool->id}")->assertOk();
        $this->assertSoftDeleted($tool);
        $this->getJson("/api/tools/{$tool->id}")->assertNotFound();

        $this->postJson("/api/tools/{$tool->id}/restore")
            ->assertOk()
            ->assertJsonPath('sticker_number', 'L-004')
            ->assertJsonPath('category.name', 'Boren en zagen');

        $this->assertNotSoftDeleted($tool);
        $this->assertSame(1, $tool->fresh()->accessories()->count());
    }

    public function test_a_deleted_sticker_number_is_not_given_out_again(): void
    {
        $this->actingAs($this->volunteer());

        $this->deleteJson('/api/tools/'.Tool::firstWhere('sticker_number', 'L-017')->id)->assertOk();

        $this->postJson('/api/tools', $this->validTool())
            ->assertCreated()
            ->assertJsonPath('sticker_number', 'L-018');
    }

    public function test_a_guest_cannot_delete_or_restore_a_tool(): void
    {
        $tool = Tool::firstWhere('sticker_number', 'L-004');

        $this->deleteJson("/api/tools/{$tool->id}")->assertUnauthorized();
        $this->postJson("/api/tools/{$tool->id}/restore")->assertUnauthorized();

        $this->assertNotSoftDeleted($tool);
    }

    public function test_a_guest_cannot_update_a_tool(): void
    {
        $tool = Tool::firstWhere('sticker_number', 'L-004');

        $this->putJson("/api/tools/{$tool->id}", $this->validTool())->assertUnauthorized();

        $this->assertSame('Tegelzaag', $tool->fresh()->name);
    }

    public function test_a_member_cannot_manage_tools(): void
    {
        $tool = Tool::firstWhere('sticker_number', 'L-004');
        $deleted = Tool::firstWhere('sticker_number', 'L-005');
        $deleted->delete();

        $this->actingAs(User::factory()->create(['role' => UserRole::Lid]));

        $this->postJson('/api/tools', $this->validTool())->assertForbidden();
        $this->putJson("/api/tools/{$tool->id}", $this->validTool())->assertForbidden();
        $this->deleteJson("/api/tools/{$tool->id}")->assertForbidden();
        $this->postJson("/api/tools/{$deleted->id}/restore")->assertForbidden();

        $this->assertSame(17, Tool::withTrashed()->count());
        $this->assertSame('Tegelzaag', $tool->fresh()->name);
        $this->assertNotSoftDeleted($tool);
        $this->assertSoftDeleted($deleted);
    }

    public function test_categories_are_listed_for_the_form(): void
    {
        $this->actingAs($this->volunteer())->getJson('/api/categories')
            ->assertOk()
            ->assertJsonCount(5)
            ->assertJsonPath('0.name', 'Boren en zagen');
    }
}
