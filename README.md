# Secret Santa

A small web app for organising a Secret Santa gift exchange with family, friends or colleagues. Available in English and Greek.

## What it does

1. **Create a group.** Give it a name, a budget per gift and an optional gift day. You can create as many groups as you like, and also be a member of groups other people organise.
2. **Invite people by email.** Everyone gets an invitation link. People without an account sign up first and join straight away.
3. **Write a wishlist.** Each member lists what they would like, with an optional link and note, and marks the list as ready.
4. **Draw names.** The organiser starts the draw. Everyone gets exactly one person to buy for, never themselves. Couples or anyone else can be kept apart with exclusions.
5. **Keep the secret.** Each person only sees who _they_ are buying for, along with that person's wishlist. Santas can send anonymous questions to their giftee ("What size are you?"), and the giftee can answer without knowing who asked.
6. **Reveal.** When the gifts are opened, the organiser can reveal who gave to whom.

The site has a festive look that switches to a winter-night theme in the evening (17:00–07:00), or stays on day or night if you prefer.

## Built with

- [Laravel](https://laravel.com) (PHP 8.5)
- [Inertia](https://inertiajs.com) with [Vue 3](https://vuejs.org) and TypeScript
- [Tailwind CSS](https://tailwindcss.com)
- SQLite (any database Laravel supports will work)

## Getting started

### Requirements

- PHP 8.5 with the `sqlite3` and `intl` extensions
- Composer
- Node.js 22 and npm

### Install

```bash
git clone https://github.com/sergiodk5/secret-santa.git
cd secret-santa

cp .env.example .env
touch database/database.sqlite
composer setup
```

`composer setup` installs the PHP and JavaScript dependencies, generates the app key, creates the database tables and builds the frontend.

### Run it

```bash
php artisan dev
```

This starts the web server, the Vite dev server, a queue worker and a log viewer together. Open the URL shown in the terminal (by default http://localhost:8000).

### Try it with demo data

```bash
php artisan migrate:fresh --seed
```

This creates a demo family with wishlists and a group that has already been drawn. Log in as `eleni@example.com` with the password `password`.

## Email

The app sends emails for account verification, invitations, the draw and anonymous questions. Locally they are written to `storage/logs/laravel.log` instead of being sent.

### Read emails locally (optional)

If you have Docker, you can catch every email in a real inbox with [Mailpit](https://mailpit.axllent.org):

```bash
docker compose up -d
```

Then point the app at it in `.env`:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
```

Open http://localhost:8025 to read the emails. Stop it with `docker compose down`.

### Send real emails

To send real emails, set an SMTP provider in `.env`. For example, with [Resend](https://resend.com):

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.resend.com
MAIL_PORT=587
MAIL_USERNAME=resend
MAIL_PASSWORD=your-resend-api-key
MAIL_FROM_ADDRESS="santa@your-domain.com"
MAIL_FROM_NAME="Secret Santa"
```

Emails are sent through the queue, so keep a queue worker running in production:

```bash
php artisan queue:work
```

## License

Released under the [MIT License](LICENSE).
