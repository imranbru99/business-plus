# Pebblewest

Pebblewest in Riyadh: For local business in Riyadh, Pebblewest uses Business Plus instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Pebblewest](docs/screenshots/dashboard.svg)

Business Plus is the local business desk Pebblewest runs in Riyadh, Saudi Arabia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pebblewest
- Admin at `/admin` with a dashboard that counts every book in SAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PEBB-0992`
- Three roles: owner, lead, and floor
- Sample rows that name Pebblewest and are not the rows of another app
- Chat on the public site
- Saudi Arabia profile: SAR, VAT 15%, timezone Asia/Riyadh, locale ar_SA, address 1092 King Fahd Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pebblewest uses Business Plus to keep the day's work in Riyadh: the main record, the people who pay, the money in SAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PEBB-0992`

This copy is seeded for Saudi Arabia (SAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pebblewest only.

## Books

### Business Plus

Table `b0992_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Channel** (`channel_name`, string)
- **Location** (`location_name`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Business Plus record 1 · Omar Farouk Pebblewest · Pebblewest · 4488.00
- Business Plus record 2 · Layla Rahal Pebblewest · Pebblewest · 4512.00
- Business Plus record 3 · Hassan Farouk Pebblewest · Pebblewest · 4536.00
- Business Plus record 4 · Yara Rahal Pebblewest · Pebblewest · 4560.00

### Accounts · Business Plus

Table `b0992_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **Open balance** (`open_balance`, decimal)
- **Customer since** (`since_on`, date)
- **Credit ok** (`credit_ok`, bool)
- **Due** (`due_on`, date)

Sample rows already loaded:

- Business Plus party 1 · Karim Farouk Pebblewest · Pebblewest · 4499.00
- Business Plus party 2 · Hiba Rahal Pebblewest · Pebblewest · 4523.00
- Business Plus party 3 · Samir Farouk Pebblewest · Pebblewest · 4547.00
- Business Plus party 4 · Dina Rahal Pebblewest · Pebblewest · 4571.00

### Money · Pebblewest

Table `b0992_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Receipt sent** (`receipt_sent`, bool)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Business Plus cash 1 · Rashid Farouk Pebblewest · Pebblewest · 4510.00
- Business Plus cash 2 · Salma Rahal Pebblewest · Pebblewest · 4534.00
- Business Plus cash 3 · Farid Farouk Pebblewest · Pebblewest · 4558.00
- Business Plus cash 4 · Amira Rahal Pebblewest · Pebblewest · 4582.00

### Crew · Riyadh

Table `b0992_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Review** (`review_on`, date)

Sample rows already loaded:

- Business Plus crew 1 · Omar Farouk Pebblewest · Pebblewest · 4521.00
- Business Plus crew 2 · Layla Rahal Pebblewest · Pebblewest · 4545.00
- Business Plus crew 3 · Hassan Farouk Pebblewest · Pebblewest · 4569.00
- Business Plus crew 4 · Yara Rahal Pebblewest · Pebblewest · 4593.00

### Suppliers · Business Plus

Table `b0992_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Business Plus supply 1 · Karim Farouk Pebblewest · Pebblewest · 4532.00
- Business Plus supply 2 · Hiba Rahal Pebblewest · Pebblewest · 4556.00
- Business Plus supply 3 · Samir Farouk Pebblewest · Pebblewest · 4580.00
- Business Plus supply 4 · Dina Rahal Pebblewest · Pebblewest · 4604.00

### Diary · Pebblewest

Table `b0992_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Business Plus diary 1 · Rashid Farouk Pebblewest · Pebblewest · 4543.00
- Business Plus diary 2 · Salma Rahal Pebblewest · Pebblewest · 4567.00
- Business Plus diary 3 · Farid Farouk Pebblewest · Pebblewest · 4591.00
- Business Plus diary 4 · Amira Rahal Pebblewest · Pebblewest · 4615.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pebblewest Owner | admin@example.com | password | Every book, settings, and users |
| Omar Farouk Pebblewest | manager@business-plus.test | password | Money, crew, and suppliers |
| Layla Rahal Pebblewest | staff@business-plus.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Plus**. The first sample already there is “Business Plus record 1 · Omar Farouk Pebblewest · Pebblewest”.
3. The lead checks **Money · Pebblewest** and marks what was paid.
4. Crew changes go on **Crew · Riyadh**. Supplier changes go on **Suppliers · Business Plus**.
5. The day closes with a line on **Diary · Pebblewest**.
6. Settings is where the owner changes the logo, the Saudi Arabia tax, or the SAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pebblewest.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pebblewest uses it for the desk assistant: draft a reply, summarize **Diary · Pebblewest**, or turn a local business note into a customer message in the language of Saudi Arabia.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Pebblewest uses it when a SAR document has to print in the script Riyadh actually uses. An invoice prefix `PEBB-0992`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Plus stay readable in the local script. A post, a knowledge article, or a record title from **Business Plus** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pebblewest in Riyadh
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in SAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Saudi Arabia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

