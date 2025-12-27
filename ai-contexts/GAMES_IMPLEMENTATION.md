# Games CRUD Implementation

## Summary
Complete CRUD implementation for Games management in the Mafia Laravel application, following the same pattern as Roles and Scenarios.

## Database Schema

### Migration: `2025_12_26_140300_create_games_table.php`
- `id` - bigInteger (primary key)
- `creator_id` - foreignId (references admins table)
- `name` - varchar(60)
- `status` - tinyInteger (default: 1) - Comment: "1=>waiting,2=>processing,3=>ended"
- `code` - varchar(30) - unique - **Auto-generated**
- `turn_time` - integer (in seconds)
- `player_count` - integer
- `citizen_count` - integer
- `mafia_count` - integer
- **No timestamps** (created_at/updated_at excluded)

## Model: `app/Models/Game.php`

### Features
- `$timestamps = false` (no timestamps)
- Mass assignable fields including `creator_id`
- Status constants: `STATUS_WAITING`, `STATUS_PROCESSING`, `STATUS_ENDED`
- Relationship: `creator()` - belongsTo Admin
- Accessor: `getStatusLabelAttribute()` for status labels

## Service Layer: `app/Services/GameService.php`

### Methods
- `getAllGames(?int $perPage)` - List all games with optional pagination
- `getGameById(int $id)` - Get single game
- `createGame(array $data)` - Create game with:
  - **Auto-generated unique code** (format: GAME-XXXXXXXX)
  - **Auto-set creator_id** from authenticated admin
- `updateGame(Game $game, array $data)` - Update game
- `deleteGame(Game $game)` - Delete game
- `getGamesByStatus(int $status, ?int $perPage)` - Filter by status
- `getGameByCode(string $code)` - Find by code
- `generateUniqueCode()` - Protected method to generate unique game codes

## Request Validation

### CreateGameRequest
**Required Fields:**
- `name` - string, max:60
- `status` - integer, in:[1,2,3]
- `turn_time` - integer, min:1
- `player_count` - integer, min:1
- `citizen_count` - integer, min:0
- `mafia_count` - integer, min:0

**Note:** `code` field is NOT required - auto-generated in service layer

### UpdateGameRequest
All fields are optional (using `sometimes` validation rule)

## Controller: `app/Http/Controllers/GameController.php`

### Routes & Methods
- `GET /games` - `index()` - List all games
- `GET /games/create` - `create()` - Show create form
- `POST /games` - `store()` - Store new game
- `GET /games/{id}` - `show()` - Show single game
- `GET /games/{id}/edit` - `edit()` - Show edit form
- `PUT /games/{id}` - `update()` - Update game
- `DELETE /games/{id}` - `destroy()` - Delete game

All methods return views/redirects with Persian success/error messages.

## Blade Views (Persian/RTL)

### `resources/views/admin/games/index.blade.php`
- Table showing: ID, Name, Code, Status, Turn Time, Player Count, Citizen Count, Mafia Count
- Status badges: Warning (waiting), Info (processing), Success (ended)
- Edit and Delete actions
- "Create New Game" button
- Pagination support

### `resources/views/admin/games/create.blade.php`
**Form Fields:**
- Name - text input
- Status - radio buttons (3 options: در انتظار, در حال انجام, پایان یافته)
- Turn Time - number input (in seconds)
- Player Count - number input
- Citizen Count - number input
- Mafia Count - number input

**Hidden/Auto-generated:**
- Code field (generated automatically)
- Creator ID (set from authenticated admin)

### `resources/views/admin/games/edit.blade.php`
Same as create form, plus:
- Disabled code field (shows existing code, not editable)
- Pre-filled with existing game data

## Factory & Seeder

### `database/factories/GameFactory.php`
- Generates realistic game data
- Smart calculation: `citizen_count + mafia_count = player_count`
- Includes `creator_id` (creates Admin if needed)
- State methods: `waiting()`, `processing()`, `ended()`

### `database/seeders/GameSeeder.php`
Creates sample data:
- 5 waiting games
- 3 processing games
- 7 ended games

## Routes

Added to `routes/web.php`:
```php
Route::resource('games', GameController::class)->middleware('auth')->names('games');
```

## Key Features Implemented

✅ Complete CRUD operations
✅ Auto-generated unique game codes
✅ Creator ID automatically set from authenticated admin
✅ No timestamps (as requested)
✅ Persian RTL interface
✅ Input validation with custom messages
✅ Status management with radio buttons
✅ Integer inputs for counts and time
✅ Pagination support
✅ Factory with smart data generation
✅ Seeder with sample data

## Usage

1. Run migration: `php artisan migrate`
2. Seed data: `php artisan db:seed --class=GameSeeder`
3. Access: Navigate to `/games` in admin panel
