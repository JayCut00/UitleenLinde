<?php

namespace Database\Seeders;

use App\Enums\ToolStatus;
use App\Models\Category;
use App\Models\Tool;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    /**
     * Vult de inventaris uit docs/ERD.md.
     *
     * Bestaande voorwerpen worden overgeslagen, zodat opnieuw seeden
     * geen aanpassingen overschrijft.
     */
    public function run(): void
    {
        foreach ($this->inventory() as $categoryName => $tools) {
            $category = Category::firstOrCreate(['name' => $categoryName]);

            foreach ($tools as [$sticker, $name, $description, $days, $warning, $accessories]) {
                $tool = Tool::firstOrCreate(['sticker_number' => $sticker], [
                    'category_id' => $category->id,
                    'name' => $name,
                    'description' => $description,
                    'loan_period_days' => $days,
                    'safety_warning' => $warning,
                    'status' => ToolStatus::InOrde,
                ]);

                if (! $tool->wasRecentlyCreated) {
                    continue;
                }

                foreach ($accessories as $accessory => $quantity) {
                    $tool->accessories()->create(['name' => $accessory, 'quantity' => $quantity]);
                }
            }
        }

        $photos = [
            'L-001' => 'boormachine.jpg',
            'L-002' => 'boormachine.jpg',
            'L-003' => 'klopboor.jpg',
            'L-004' => 'tegelzaag.jpg',
            'L-005' => 'decoupeerzaag.jpg',
            'L-006' => 'heggenschaar.jpg',
            'L-007' => 'elektrische_maaier.jpg',
            'L-008' => 'kruiwagen.jpg',
            'L-009' => 'bladblazer.jpg',
            'L-010' => 'hogedruk_reiniger.jpg',
            'L-011' => 'tapijtreiniger.jpg',
            'L-012' => 'behangafstomer.jpg',
            'L-013' => 'kitpistool.jpg',
            'L-014' => 'waterpas.jpg',
            'L-015' => 'schroevendraaier_set.jpg',
            'L-016' => '3-treden-trap.jpg',
            'L-017' => 'ladder.jpg',
        ];

        foreach ($photos as $sticker => $file) {
            Tool::where('sticker_number', $sticker)
                ->whereNull('photo_path')
                ->update(['photo_path' => "product_photos/$file"]);
        }
    }

    /**
     * Per voorwerp: sticker, naam, beschrijving, uitleentermijn in dagen,
     * veiligheidswaarschuwing en accessoires (naam => aantal, null = onbekend).
     *
     * @return array<string, list<array{string, string, string, int, string, array<string, int|null>}>>
     */
    private function inventory(): array
    {
        return [
            'Boren en zagen' => [
                ['L-001', 'Boormachine', 'Boormachine Bosch blauw in koffer met bijbehorende boortjes', 7, 'Draag een veiligheidsbril', ['Koffer met boortjes' => 1]],
                ['L-002', 'Boormachine', 'Boormachine Bosch blauw in koffer met bijbehorende boortjes', 7, 'Draag een veiligheidsbril', ['Koffer met boortjes' => 1]],
                ['L-003', 'Klopboormachine', 'Klopboormachine Bosch', 7, 'Draag gehoorbescherming en veiligheidsbril', []],
                ['L-004', 'Tegelzaag', 'Tegelzaag met diamantschijf', 3, 'Draag veiligheidsbril en stofmasker', ['Reserve zaagblad' => 1]],
                ['L-005', 'Decoupeerzaag', 'Decoupeerzaag Bosch', 7, 'Stekker eruit bij wisselen zaagblad', ['Zaagblaadjes' => null]],
            ],
            'Tuin' => [
                ['L-006', 'Heggenschaar', 'Heggenschaar elektrisch', 7, 'Houd snoer weg van de messen', ['Beschermkap' => 1]],
                ['L-007', 'Elektrische maaier', 'Elektrische maaier Bosch', 7, 'Houd handen en voeten weg van het mes', []],
                ['L-008', 'Kruiwagen', 'Kruiwagen Ford', 7, 'Niet overbeladen, til met rechte rug', []],
                ['L-009', 'Bladblazer', 'Bladblazer Stihl', 7, 'Draag gehoorbescherming en veiligheidsbril', []],
            ],
            'Schoonmaken' => [
                ['L-010', 'Hogedrukreiniger', 'Hogedrukreiniger Karcher', 3, 'Nooit op mensen of dieren richten', ['Lans' => 1, 'Opzetstuk' => 3]],
                ['L-011', 'Tapijtreiniger', 'Tapijtreiniger blauw', 7, 'Stekker eruit bij vullen of legen', []],
            ],
            'Klussen in huis' => [
                ['L-012', 'Behangafstomer', 'Behangafstomer deWalt', 7, 'Pas op voor hete stoom', []],
                ['L-013', 'Kitpistool', 'Kitpistool metaal rood', 7, 'Zorg voor goede ventilatie', []],
                ['L-014', 'Waterpas', 'Waterpas Ivena', 7, 'Niet laten vallen, kan breken', []],
                ['L-015', 'Set schroevendraaiers', '3x kruiskop, 4x platkop, Torx 5 tm 25', 7, 'Niet gebruiken onder spanning', []],
            ],
            'Ladders' => [
                ['L-016', '3-treden-trap', 'Keukentrapje', 7, 'Alleen op vlakke ondergrond gebruiken', []],
                ['L-017', 'Ladder van 4 meter', 'Ladder uitschuifbaar', 7, 'Controleer vergrendeling, zet stabiel neer', []],
            ],
        ];
    }
}
