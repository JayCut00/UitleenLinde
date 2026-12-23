# Uitleenkast Linde

## Doel

Dit is een laravel + vue project voor een volgsysteem van uitgeleende goederen voor een buurthuis

## Over het project

Het buurthuis houdt de uitleen van materialen bij in een schriftje. Deze webapp zorgt voor een overzichtelijke inventaris en notities voor het uitleenproces. In dit project staan fictieve inloggegevens, (ria/henk)@linde.nl, ww: password.

## Techstack

- Laravel
- Vue
- Vue router

## Architectuurkeuze

Er is gekozen voor Laravel met Vue vanwege de ervaring die ik hiermee heb. Er is gekozen voor een SPA vanwege het gebrek aan kennis van Inertia, welke ik later wil leren.

## Installatie

## Vereisten

- PHP >= 8.3
- Composer
- Node.js >= 20
- NPM
- SQlite
- Git

## 1. Kloon de repo

```bash
git clone https://github.com/jaycut00/UitleenLinde.git
cd UitleenLinde
```

## 2. Installeer PHP dependencies

```bash
composer install
```

## 3. Installeer JS dependencies

```bash
npm install
```

## 4. Environment opzetten

Voorbeeld .env kopieren

```bash
cp .env.example .env
```

Nieuwe application key maken

```bash
php artisan key:generate
```

Het project gebruikt SQLite. Dit staat al goed in .env.example, je hoeft dus niets aan te passen

```env
DB_CONNECTION=sqlite
```

## 5. Database migraties runnen

```bash
php artisan migrate
```

## 6. Nieuwe Laravel server starten

**Terminal 1 - Laravel**

```bash
php artisan serve
```

De applicatie is nu werkend op:

http://127.0.0.1:8000

**Terminal 2 - Vite/vue**

```bash
npm run dev
```

## 7. Testen

Bouw eerst eenmalig de frontend, de tests laden namelijk ook de Vue pagina

```bash
npm run build
```

Tests runnen

```bash
php artisan test
```
