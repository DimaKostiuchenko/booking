# Booking

## Setup

### Requirements
- Docker Desktop (Sail)
- Composer

### Quick start (Sail)
```sh
composer install
cp .env.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --force

```

### Run locally
```sh
./vendor/bin/sail up -d
./vendor/bin/sail npm run dev
```

### Tests and lint
```sh
./vendor/bin/sail composer test
./vendor/bin/sail composer run lint
```
