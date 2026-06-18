# SmartFood

Laravel 12 API backend for a mobile food nutrition tracking app with Google Gemini AI food photo analysis.

## Tech Stack

- **Backend**: Laravel 12, PHP 8.2
- **Auth**: Laravel Sanctum
- **AI**: Google Gemini 1.5 Flash (google-gemini-php/client)
- **Database**: SQLite
- **Testing**: Pest 3

## Features

- User registration & authentication (Sanctum tokens)
- Food photo scanning via Google Gemini AI
- Nutrition data extraction (calories, protein, carbs, fat)
- Indonesian food context support
- Dashboard with daily/weekly stats
- Weight tracking
- Achievement system

## Setup

```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate
php artisan storage:link
npm install && npm run build
```

Add your Gemini API key to `.env`:
```
GEMINI_API_KEY=your_key_here
```

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/register` | Register new user |
| POST | `/api/login` | Login & get token |
| DELETE | `/api/logout` | Revoke token |
| GET | `/api/dashboard` | Get dashboard data |
| POST | `/api/food-scan` | Scan food photo with Gemini |
| POST | `/api/food/manual` | Add food entry manually |
| DELETE | `/api/food/{id}` | Delete food entry |
| GET | `/api/history` | Get food history |
| GET | `/api/stats` | Get nutrition stats |
| GET | `/api/profile` | Get user profile |
| PUT | `/api/profile` | Update profile |
| POST | `/api/weight` | Add weight entry |
| GET | `/api/weight` | Get weight history |
| GET | `/api/achievements` | Get achievements |
