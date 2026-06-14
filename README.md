# DeckLab — Custom Skateboard Builder

> A full-stack web application for building custom skateboards, piece by piece.

DeckLab lets you design your ideal skateboard setup by selecting and customizing individual components — decks, wheels, trucks, and griptape — with a real-time 3D preview powered by Three.js.

---

## Features

- **3D Deck Customizer** — Real-time preview with color, texture, image upload, and text engraving via Three.js
- **Component Selection** — Browse and configure decks, wheels, trucks, and griptape with specs and pricing
- **Shopping Cart & Orders** — Full cart system with order tracking
- **Customer Accounts** — Registration, login, profile, and order history
- **Showcase Gallery** — Community design gallery with likes and upload system
- **Admin Panel** — Filament-powered dashboard for product, order, and showcase management
- **TWK Everett Typography** — Custom self-hosted font for a premium look

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 11 (PHP) |
| Frontend | Blade, TailwindCSS, Vanilla JS |
| 3D Engine | Three.js |
| Admin Panel | Filament v3 |
| Database | SQLite |
| Build Tool | Vite |
| Font | TWK Everett (Light & Regular) |

---

## Local Setup

```bash
# 1. Clone the repository
git clone https://github.com/YOUR_USERNAME/Web_decklab.git
cd Web_decklab

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Setup environment
cp .env.example .env
php artisan key:generate

# 5. Run migrations & seeders
php artisan migrate --seed

# 6. Link storage
php artisan storage:link

# 7. Start development servers
npm run dev
php artisan serve
```

Then visit `http://127.0.0.1:8000`

---

## Screenshots

> Landing page, 3D deck customizer, component selection, and admin dashboard.

---

## Project Structure

```
Web_decklab/
├── app/
│   ├── Filament/          # Admin panel resources
│   ├── Http/Controllers/  # Route controllers
│   └── Models/            # Eloquent models
├── public/
│   ├── fonts/             # TWK Everett font files
│   ├── images/            # Product & showcase images
│   └── models/            # 3D model assets
├── resources/
│   ├── css/               # TailwindCSS + custom styles
│   ├── js/                # Three.js customizers
│   └── views/             # Blade templates
└── database/
    └── migrations/        # Database schema
```

---

## License

This project is for portfolio and educational purposes.
