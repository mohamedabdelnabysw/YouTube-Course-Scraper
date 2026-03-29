# YouTube Playlist Fetcher

A Laravel application that accepts categories, uses AI to generate course titles, searches YouTube for playlists, and displays the results in a beautiful dark-themed UI.

## Requirements

- PHP 8.4
- MySQL
- Composer
- Docker (optional)

## Setup

```bash
# Clone and install
composer install

# Configure environment
cp .env.example .env
php artisan key:generate

# Set your API keys in .env
OPENAI_API_KEY=your-openai-api-key
YOUTUBE_API_KEY=your-youtube-api-key

# Run migrations
php artisan migrate
```

### Docker Setup

```bash
docker-compose up -d
docker exec youtube-app composer install
docker exec youtube-app php artisan key:generate
docker exec youtube-app php artisan migrate
```

The app will be available at `http://localhost:8051`.

## API Configuration

| Variable | Description |
|---|---|
| `OPENAI_API_KEY` | Your OpenAI API key (used for generating course titles) |
| `YOUTUBE_API_KEY` | Your YouTube Data API v3 key (used for searching playlists) |

## Running the Queue Worker

The app dispatches a `ProcessCategoryJob` per category. You need a queue worker running to process them:

```bash
# Local
php artisan queue:work --tries=3

# Docker
docker exec youtube-app php artisan queue:work --tries=3

# Or use the dev script (serves app + queue + logs + vite)
composer run dev
```

## Architecture

```
app/
├── Http/
│   ├── Controllers/
│   │   └── PlaylistController.php    # Thin controller: show form, dispatch jobs
│   └── Requests/
│       └── FetchPlaylistsRequest.php # Validation + category parsing
├── Jobs/
│   └── ProcessCategoryJob.php        # Orchestrates: AI → YouTube → DB per category
├── Models/
│   └── Playlist.php                  # Eloquent model with #[Fillable]
└── Services/
    ├── AIService.php                 # OpenAI Chat Completions integration
    ├── YouTubeService.php            # YouTube Data API v3 search
    └── PlaylistService.php           # Playlist persistence with deduplication
```

## Testing

```bash
# Run all tests
php artisan test --compact

# Run specific test file
php artisan test tests/Feature/PlaylistControllerTest.php
```
