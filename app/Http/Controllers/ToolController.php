<?php

namespace App\Http\Controllers;

use App\Enums\ToolStatus;
use App\Models\Tool;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ToolController extends Controller
{
    /** Begin van photo_path voor geüploade foto's (de opslaglocatie product_photos). */
    private const UPLOAD_PREFIX = 'product_photos/uploads/';

    /**
     * Slaat een nieuw apparaat op. Het stickernummer wordt automatisch uitgedeeld.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);

        // In een transactie, zodat twee gelijktijdige opslagen niet hetzelfde stickernummer krijgen.
        $tool = DB::transaction(function () use ($data) {
            $data['sticker_number'] = $this->nextStickerNumber();

            return Tool::create($data);
        });

        return response()->json($tool->load('category'), 201);
    }

    /**
     * Werkt een bestaand apparaat bij. Het stickernummer blijft gelijk.
     * Zonder nieuwe foto blijft de huidige foto staan.
     */
    public function update(Request $request, Tool $tool): JsonResponse
    {
        $oldPhoto = $tool->photo_path;

        $tool->update($this->validated($request));

        if ($tool->photo_path !== $oldPhoto) {
            $this->deleteUploadedPhoto($oldPhoto);
        }

        return response()->json($tool->load('category'));
    }

    /**
     * Verwijdert een vervangen foto, maar alleen als het een upload is.
     * Elke upload heeft een unieke naam en hoort bij één apparaat. Foto's uit de
     * InventorySeeder worden soms gedeeld (L-001 en L-002) en blijven dus altijd staan.
     */
    private function deleteUploadedPhoto(?string $path): void
    {
        $prefix = self::UPLOAD_PREFIX;

        if ($path !== null && str_starts_with($path, $prefix)) {
            Storage::disk('product_photos')->delete(substr($path, strlen($prefix)));
        }
    }

    /**
     * Controleert de invoer van het formulier en slaat een meegestuurde foto op.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:'.Tool::MAX_NAME_LENGTH],
            'description' => ['required', 'string', 'max:'.Tool::MAX_DESCRIPTION_LENGTH],
            'loan_period_days' => ['required', 'integer', 'min:'.Tool::MIN_LOAN_PERIOD_DAYS, 'max:'.Tool::MAX_LOAN_PERIOD_DAYS],
            'safety_warning' => ['nullable', 'string', 'max:'.Tool::MAX_SAFETY_WARNING_LENGTH],
            'status' => ['required', Rule::enum(ToolStatus::class)],
            'photo' => ['nullable', 'image', 'max:'.Tool::MAX_PHOTO_KB],
        ]);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = self::UPLOAD_PREFIX.$request->file('photo')->store('', 'product_photos');
        }
        unset($data['photo']);

        return $data;
    }

    /**
     * Het volgende vrije nummer in de reeks L-001, L-002, ...
     */
    private function nextStickerNumber(): string
    {
        $highest = Tool::query()
            ->where('sticker_number', 'like', 'L-%')
            ->pluck('sticker_number')
            ->map(fn (string $sticker): int => (int) substr($sticker, 2))
            ->max() ?? 0;

        return sprintf('L-%03d', $highest + 1);
    }
}
