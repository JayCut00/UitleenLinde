# ERD Uitleenkast Linde

Dit ERD beschrijft de inventaris: categorieën, voorwerpen en accessoires.

```mermaid
erDiagram
    CATEGORIES ||--o{ TOOLS : "bevat"
    TOOLS ||--o{ ACCESSORIES : "heeft"

    CATEGORIES {
        bigint id PK
        string name UK "bijv. Tuin"
        timestamp created_at
        timestamp updated_at
    }

    TOOLS {
        bigint id PK
        bigint category_id FK
        string sticker_number UK "formaat L-001"
        string name "bijv. Boormachine"
        string photo_path "leeg = geen foto"
        string description "korte beschrijving"
        int loan_period_days "uitleentermijn in dagen"
        text safety_warning "leeg = geen waarschuwing"
        string status "in_orde, kapot of in_reparatie"
        timestamp created_at
        timestamp updated_at
    }

    ACCESSORIES {
        bigint id PK
        bigint tool_id FK
        string name "bijv. Lans"
        int quantity "leeg = aantal onbekend"
        timestamp created_at
        timestamp updated_at
    }
```

## Relaties

- Een categorie bevat nul of meer voorwerpen. Een voorwerp hoort bij precies één categorie.
- Een voorwerp heeft nul of meer accessoires. Een accessoire hoort bij precies één voorwerp.

## Keuzes

- **Elk fysiek voorwerp is een eigen rij in `tools`.** De twee boormachines hebben dus elk een eigen stickernummer en zijn apart te volgen.
- **Accessoires hebben geen stickernummer.** Ze horen bij het voorwerp waarmee ze worden uitgeleend.
- **Het stickernummer is uniek, maar niet de primaire sleutel.** Een sticker kan zo vervangen worden zonder dat relaties breken.
- **Het vervangen van een foto gebeurt op 1 plek.** Als Ria een foto vervangt, hoeft dat alleen in haar eigen omgeving. De productpagina update dan mee. Als Ria akkoord hiermee is, en de boormachines zijn identiek, houden we aan dat het om 'een' product gaat. Dan kan er op de pagina komen te staan "Beschikbaar: 2"
- **Sorteren en typvariaties worden meegenomen** Bijvoorbeeld de boormachines horen bij elkaar omdat ze onder dezelfde categorie staan. Een spatie wordt rekening mee gehouden in de code, zodat deze automatisch verwijderd wordt in de query.
- **Verandering van uitleentermijn** Als Ria er voor kiest om de uitlevertermijn te verkorten of verlengen, wordt er een prompt getoont die vraagt of ze dit ook toe wil passen op de andere boormachine.

## Inventaris

De nummers lopen door in de volgorde van de categorieën.

| Foto | Sticker | Categorie       | Voorwerp              | Accessoires                    | Korte beschrijving                                          | Uitleentermijn | Veiligheidswaarschuwing                    | Status (in_orde, kapot, in_reparatie) |
| ---- | ------- | --------------- | --------------------- | ------------------------------ | ----------------------------------------------------------- | -------------- | ------------------------------------------ | ------------------------------------- |
|      | L-001   | Boren en zagen  | Boormachine           | Koffer met boortjes            | Boormachine Bosch blauw in koffer met bijbehorende boortjes | 7 dagen        | Draag een veiligheidsbril                  | in_orde                               |
|      | L-002   | Boren en zagen  | Boormachine           | Koffer met boortjes            | Boormachine Bosch blauw in koffer met bijbehorende boortjes | 7 dagen        | Draag een veiligheidsbril                  | in_orde                               |
|      | L-003   | Boren en zagen  | Klopboormachine       | -                              | Klopboormachine Bosch                                       | 7 dagen        | Draag gehoorbescherming en veiligheidsbril | in_orde                               |
|      | L-004   | Boren en zagen  | Tegelzaag             | Reserve zaagblad               | Tegelzaag met diamantschijf                                 | 3 dagen        | Draag veiligheidsbril en stofmasker        | in_orde                               |
|      | L-005   | Boren en zagen  | Decoupeerzaag         | Zaagblaadjes (aantal onbekend) | Decoupeerzaag Bosch                                         | 7 dagen        | Stekker eruit bij wisselen zaagblad        | in_orde                               |
|      | L-006   | Tuin            | Heggenschaar          | Beschermkap                    | Heggenschaar elektrisch                                     | 7 dagen        | Houd snoer weg van de messen               | in_orde                               |
|      | L-007   | Tuin            | Elektrische maaier    | -                              | Elektrische maaier Bosch                                    | 7 dagen        | Houd handen en voeten weg van het mes      | in_orde                               |
|      | L-008   | Tuin            | Kruiwagen             | -                              | Kruiwagen Ford                                              | 7 dagen        | Niet overbeladen, til met rechte rug       | in_orde                               |
|      | L-009   | Tuin            | Bladblazer            | -                              | Bladblazer Stihl                                            | 7 dagen        | Draag gehoorbescherming en veiligheidsbril | in_orde                               |
|      | L-010   | Schoonmaken     | Hogedrukreiniger      | Lans, 3 opzetstukken           | Hogedrukreiniger Karcher                                    | 3 dagen        | Nooit op mensen of dieren richten          | in_orde                               |
|      | L-011   | Schoonmaken     | Tapijtreiniger        | -                              | Tapijtreiniger blauw                                        | 7 dagen        | Stekker eruit bij vullen of legen          | in_orde                               |
|      | L-012   | Klussen in huis | Behangafstomer        | -                              | Behangafstomer deWalt                                       | 7 dagen        | Pas op voor hete stoom                     | in_orde                               |
|      | L-013   | Klussen in huis | Kitpistool            | -                              | Kitpistool metaal rood                                      | 7 dagen        | Zorg voor goede ventilatie                 | in_orde                               |
|      | L-014   | Klussen in huis | Waterpas              | -                              | Waterpas Ivena                                              | 7 dagen        | Niet laten vallen, kan breken              | in_orde                               |
|      | L-015   | Klussen in huis | Set schroevendraaiers | -                              | 3x kruiskop, 4x platkop, Torx 5 tm 25                       | 7 dagen        | Niet gebruiken onder spanning              | in_orde                               |
|      | L-016   | Ladders         | 3-treden-trap         | -                              | Keukentrapje                                                | 7 dagen        | Alleen op vlakke ondergrond gebruiken      | in_orde                               |
|      | L-017   | Ladders         | Ladder van 4 meter    | -                              | Ladder uitschuifbaar                                        | 7 dagen        | Controleer vergrendeling, zet stabiel neer | in_orde                               |
