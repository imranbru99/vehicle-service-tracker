# Fableloft

Vehicle Service Tracker at Fableloft is how a Bangkok garage opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Fableloft](docs/screenshots/dashboard.svg)

Vehicle Service Tracker is the automotive desk Fableloft runs in Bangkok, Thailand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in THB. Tax is seeded as VAT at 7%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Fableloft
- Admin at `/admin` with a dashboard that counts every book in THB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `FABL-0732`
- Three roles: owner, lead, and floor
- Sample rows that name Fableloft and are not the rows of another app
- Chat on the public site
- Thailand profile: THB, VAT 7%, timezone Asia/Bangkok, locale th_TH, address 832 Sukhumvit
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Fableloft uses Vehicle Service Tracker to keep the day's work in Bangkok: the main record, the people who pay, the money in THB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `FABL-0732`

This copy is seeded for Thailand (THB, VAT 7%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Fableloft only.

## Books

### Vehicle Service Tracker

Table `b0732_record`.

- **Job card** (`job_card`, string)
- **Plate** (`plate_no`, string)
- **Bay note** (`bay_note`, text)
- **Quantity** (`quantity_count`, int)
- **Amount** (`money_amount`, decimal)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Vehicle Service Tracker record 1 · Hana Nguyen Fableloft · Fableloft · 4348.00
- Vehicle Service Tracker record 2 · Kenji Tran Fableloft · Fableloft · 4372.00
- Vehicle Service Tracker record 3 · Mei Nguyen Fableloft · Fableloft · 4396.00
- Vehicle Service Tracker record 4 · Sora Tran Fableloft · Fableloft · 4420.00

### Accounts · Vehicle Service Tracker

Table `b0732_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Opened** (`opened_on`, date)
- **Approved** (`approved_flag`, bool)
- **Renewal** (`renewal_on`, date)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Vehicle Service Tracker party 1 · Minh Nguyen Fableloft · Fableloft · 4359.00
- Vehicle Service Tracker party 2 · Aya Tran Fableloft · Fableloft · 4383.00
- Vehicle Service Tracker party 3 · Wei Nguyen Fableloft · Fableloft · 4407.00
- Vehicle Service Tracker party 4 · Haruto Tran Fableloft · Fableloft · 4431.00

### Money · Fableloft

Table `b0732_cash`.

- **Payer** (`payer_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Vehicle Service Tracker cash 1 · Linh Nguyen Fableloft · Fableloft · 4370.00
- Vehicle Service Tracker cash 2 · Jiwoo Tran Fableloft · Fableloft · 4394.00
- Vehicle Service Tracker cash 3 · An Nguyen Fableloft · Fableloft · 4418.00
- Vehicle Service Tracker cash 4 · Riku Tran Fableloft · Fableloft · 4442.00

### Crew · Bangkok

Table `b0732_crew`.

- **Role title** (`role_title`, string)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Vehicle Service Tracker crew 1 · Hana Nguyen Fableloft · Fableloft · 4381.00
- Vehicle Service Tracker crew 2 · Kenji Tran Fableloft · Fableloft · 4405.00
- Vehicle Service Tracker crew 3 · Mei Nguyen Fableloft · Fableloft · 4429.00
- Vehicle Service Tracker crew 4 · Sora Tran Fableloft · Fableloft · 4453.00

### Suppliers · Vehicle Service Tracker

Table `b0732_supply`.

- **Item** (`item_name`, string)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Vehicle Service Tracker supply 1 · Minh Nguyen Fableloft · Fableloft · 4392.00
- Vehicle Service Tracker supply 2 · Aya Tran Fableloft · Fableloft · 4416.00
- Vehicle Service Tracker supply 3 · Wei Nguyen Fableloft · Fableloft · 4440.00
- Vehicle Service Tracker supply 4 · Haruto Tran Fableloft · Fableloft · 4464.00

### Diary · Fableloft

Table `b0732_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Vehicle Service Tracker diary 1 · Linh Nguyen Fableloft · Fableloft · 4403.00
- Vehicle Service Tracker diary 2 · Jiwoo Tran Fableloft · Fableloft · 4427.00
- Vehicle Service Tracker diary 3 · An Nguyen Fableloft · Fableloft · 4451.00
- Vehicle Service Tracker diary 4 · Riku Tran Fableloft · Fableloft · 4475.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Fableloft Owner | admin@example.com | password | Every book, settings, and users |
| Hana Nguyen Fableloft | manager@vehicle-service-tracker.test | password | Money, crew, and suppliers |
| Kenji Tran Fableloft | staff@vehicle-service-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Vehicle Service Tracker**. The first sample already there is “Vehicle Service Tracker record 1 · Hana Nguyen Fableloft · Fableloft”.
3. The lead checks **Money · Fableloft** and marks what was paid.
4. Crew changes go on **Crew · Bangkok**. Supplier changes go on **Suppliers · Vehicle Service Tracker**.
5. The day closes with a line on **Diary · Fableloft**.
6. Settings is where the owner changes the logo, the Thailand tax, or the THB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Fableloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Fableloft uses it for the desk assistant: draft a reply, summarize **Diary · Fableloft**, or turn a automotive note into a customer message in the language of Thailand.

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

Fableloft uses it when a THB document has to print in the script Bangkok actually uses. An invoice prefix `FABL-0732`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Vehicle Service Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Vehicle Service Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Fableloft in Bangkok
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in THB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Thailand and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

