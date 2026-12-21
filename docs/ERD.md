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
        string status "bijv. beschikbaar"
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

## Inventaris

De nummers lopen door in de volgorde van de categorieën.

| Foto | Sticker | Categorie       | Voorwerp              | Accessoires                    | Korte beschrijving                                             | Uitleentermijn | Veiligheidswaarschuwing | Status |
| ---- | ------- | --------------- | --------------------- | ------------------------------ | -------------------------------------------------------------- | -------------- | ----------------------- | ------ |
|      | L-001   | Boren en zagen  | Boormachine           | Koffer met boortjes            | Boormachine deWalt in koffer met bijbehorende boortjes         |                |                         |        |
|      | L-002   | Boren en zagen  | Boormachine           | Koffer met boortjes            | Boormachine Black & Decker in koffer met bijbehorende boortjes |                |                         |        |
|      | L-003   | Boren en zagen  | Klopboormachine       | -                              | Klopboormachine Bosch                                          |                |                         |        |
|      | L-004   | Boren en zagen  | Tegelzaag             | Reserve zaagblad               | Tegelzaag met diamantschijf                                    |                |                         |        |
|      | L-005   | Boren en zagen  | Decoupeerzaag         | Zaagblaadjes (aantal onbekend) | Decoupeerzaag Bosch                                            |                |                         |        |
|      | L-006   | Tuin            | Heggenschaar          | Beschermkap                    | Heggenschaar elektrisch                                        |                |                         |        |
|      | L-007   | Tuin            | Elektrische maaier    | -                              | Elektrische maaier Bosch                                       |                |                         |        |
|      | L-008   | Tuin            | Kruiwagen             | -                              | Kruiwagen Ford                                                 |                |                         |        |
|      | L-009   | Tuin            | Bladblazer            | -                              | Bladblazer Stihl                                               |                |                         |        |
|      | L-010   | Schoonmaken     | Hogedrukreiniger      | Lans, 3 opzetstukken           | Hogedrukreiniger Karcher                                       |                |                         |        |
|      | L-011   | Schoonmaken     | Tapijtreiniger        | -                              | Tapijtreiniger blauw                                           |                |                         |        |
|      | L-012   | Klussen in huis | Behangafstomer        | -                              | Behangafstomer deWalt                                          |                |                         |        |
|      | L-013   | Klussen in huis | Kitpistool            | -                              | Kitpistool metaal rood                                         |                |                         |        |
|      | L-014   | Klussen in huis | Waterpas              | -                              | Waterpas Ivena                                                 |                |                         |        |
|      | L-015   | Klussen in huis | Set schroevendraaiers | -                              | 3x kruiskop, 4x platkop, Torx 5 tm 25                          |                |                         |        |
|      | L-016   | Ladders         | 3-treden-trap         | -                              | Keukentrapje                                                   |                |                         |        |
|      | L-017   | Ladders         | Ladder van 4 meter    | -                              | Ladder uitschuifbaar                                           |                |                         |        |
