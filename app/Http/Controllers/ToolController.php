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
    private const UPLOAD_PREFIX = 'product_photos/uploads/';

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);

        $tool = DB::transaction(function () use ($data) {
            $data['sticker_number'] = $this->nextStickerNumber();

            return Tool::create($data);
        });

        return response()->json($tool->load('category'), 201);
    }

    public function update(Request $request, Tool $tool): JsonResponse
    {
        $oldPhoto = $tool->photo_path;

        $tool->update($this->validated($request));

        if ($tool->photo_path !== $oldPhoto) {
            $this->deleteUploadedPhoto($oldPhoto);
        }

        return response()->json($tool->load('category'));
    }

    private function deleteUploadedPhoto(?string $path): void
    {
        $prefix = self::UPLOAD_PREFIX;

        if ($path !== null && str_starts_with($path, $prefix)) {
            Storage::disk('product_photos')->delete(substr($path, strlen($prefix)));
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:' . Tool::MAX_NAME_LENGTH],
            'description' => ['required', 'string', 'max:' . Tool::MAX_DESCRIPTION_LENGTH],
            'loan_period_days' => ['required', 'integer', 'min:' . Tool::MIN_LOAN_PERIOD_DAYS, 'max:' . Tool::MAX_LOAN_PERIOD_DAYS],
            'safety_warning' => ['nullable', 'string', 'max:' . Tool::MAX_SAFETY_WARNING_LENGTH],
            'status' => ['required', Rule::enum(ToolStatus::class)],
            'photo' => ['nullable', 'image', 'max:' . Tool::MAX_PHOTO_KB],
        ]);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = self::UPLOAD_PREFIX . $request->file('photo')->store('', 'product_photos');
        }
        unset($data['photo']);

        return $data;
    }

    private function nextStickerNumber(): string
    {
        $highest = Tool::withTrashed()
            ->where('sticker_number', 'like', 'L-%')
            ->pluck('sticker_number')
            ->map(fn(string $sticker): int => (int) substr($sticker, 2))
            ->max() ?? 0;

        return sprintf('L-%03d', $highest + 1);
    }

    public function destroy(Tool $tool)
    {
        $tool->delete();
        return response()->json(['message' => 'Gereedschap verwijderd']);
    }

    public function restore(Tool $tool): JsonResponse
    {
        $tool->restore();

        return response()->json($tool->load('category'));
    }
}
