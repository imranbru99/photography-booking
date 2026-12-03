# Quarrydock

Quarrydock keeps Photography Booking on one screen so a local business team in Berlin can see jobs, stock, and cash together.

![Dashboard of Quarrydock](docs/screenshots/dashboard.svg)

Photography Booking is the local business desk Quarrydock runs in Berlin, Germany. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as MwSt at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quarrydock
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUAR-0843`
- Three roles: owner, lead, and floor
- Sample rows that name Quarrydock and are not the rows of another app
- Chat on the public site
- Germany profile: EUR, MwSt 19%, timezone Europe/Berlin, locale de_DE, address 943 Friedrichstrasse
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quarrydock uses Photography Booking to keep the day's work in Berlin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, MwSt, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUAR-0843`

This copy is seeded for Germany (EUR, MwSt 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quarrydock only.

## Books

### Photography Booking

Table `b0843_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Quantity** (`qty_done`, int)
- **Window start** (`window_start`, datetime)
- **Tax** (`tax_amount`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Photography Booking record 1 · Elena Keller Quarrydock · Quarrydock · 1657.00
- Photography Booking record 2 · Jonas Lind Quarrydock · Quarrydock · 1681.00
- Photography Booking record 3 · Ines Keller Quarrydock · Quarrydock · 1705.00
- Photography Booking record 4 · Hugo Lind Quarrydock · Quarrydock · 1729.00

### Accounts · Photography Booking

Table `b0843_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Quantity** (`quantity_count`, int)
- **External reference** (`external_ref`, string)
- **Condition** (`condition_note`, text)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Photography Booking party 1 · Greta Keller Quarrydock · Quarrydock · 1668.00
- Photography Booking party 2 · Luca Lind Quarrydock · Quarrydock · 1692.00
- Photography Booking party 3 · Freya Keller Quarrydock · Quarrydock · 1716.00
- Photography Booking party 4 · Mateo Lind Quarrydock · Quarrydock · 1740.00

### Money · Quarrydock

Table `b0843_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Approved** (`approved_flag`, bool)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)

Sample rows already loaded:

- Photography Booking cash 1 · Clara Keller Quarrydock · Quarrydock · 1679.00
- Photography Booking cash 2 · Soren Lind Quarrydock · Quarrydock · 1703.00
- Photography Booking cash 3 · Petra Keller Quarrydock · Quarrydock · 1727.00
- Photography Booking cash 4 · Nolan Lind Quarrydock · Quarrydock · 1751.00

### Crew · Berlin

Table `b0843_crew`.

- **Emergency contact** (`emergency_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Photography Booking crew 1 · Elena Keller Quarrydock · Quarrydock · 1690.00
- Photography Booking crew 2 · Jonas Lind Quarrydock · Quarrydock · 1714.00
- Photography Booking crew 3 · Ines Keller Quarrydock · Quarrydock · 1738.00
- Photography Booking crew 4 · Hugo Lind Quarrydock · Quarrydock · 1762.00

### Suppliers · Photography Booking

Table `b0843_supply`.

- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Photography Booking supply 1 · Greta Keller Quarrydock · Quarrydock · 1701.00
- Photography Booking supply 2 · Luca Lind Quarrydock · Quarrydock · 1725.00
- Photography Booking supply 3 · Freya Keller Quarrydock · Quarrydock · 1749.00
- Photography Booking supply 4 · Mateo Lind Quarrydock · Quarrydock · 1773.00

### Diary · Quarrydock

Table `b0843_diary`.

- **Owner** (`owner_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Photography Booking diary 1 · Clara Keller Quarrydock · Quarrydock · 1712.00
- Photography Booking diary 2 · Soren Lind Quarrydock · Quarrydock · 1736.00
- Photography Booking diary 3 · Petra Keller Quarrydock · Quarrydock · 1760.00
- Photography Booking diary 4 · Nolan Lind Quarrydock · Quarrydock · 1784.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quarrydock Owner | admin@example.com | password | Every book, settings, and users |
| Elena Keller Quarrydock | manager@photography-booking.test | password | Money, crew, and suppliers |
| Jonas Lind Quarrydock | staff@photography-booking.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Photography Booking**. The first sample already there is “Photography Booking record 1 · Elena Keller Quarrydock · Quarrydock”.
3. The lead checks **Money · Quarrydock** and marks what was paid.
4. Crew changes go on **Crew · Berlin**. Supplier changes go on **Suppliers · Photography Booking**.
5. The day closes with a line on **Diary · Quarrydock**.
6. Settings is where the owner changes the logo, the Germany tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quarrydock.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quarrydock uses it for the desk assistant: draft a reply, summarize **Diary · Quarrydock**, or turn a local business note into a customer message in the language of Germany.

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

Quarrydock uses it when a EUR document has to print in the script Berlin actually uses. An invoice prefix `QUAR-0843`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Photography Booking stay readable in the local script. A post, a knowledge article, or a record title from **Photography Booking** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quarrydock in Berlin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Germany and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

