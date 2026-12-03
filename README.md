# Summitforge

In Riyadh, Summitforge runs Quality Report Generator as the daily book of the plant, from the first quote to the paid invoice.

![Dashboard of Summitforge](docs/screenshots/dashboard.svg)

Quality Report Generator is the manufacturing desk Summitforge runs in Riyadh, Saudi Arabia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Summitforge
- Admin at `/admin` with a dashboard that counts every book in SAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SUMM-0210`
- Three roles: owner, lead, and floor
- Sample rows that name Summitforge and are not the rows of another app
- Chat on the public site
- Saudi Arabia profile: SAR, VAT 15%, timezone Asia/Riyadh, locale ar_SA, address 310 King Fahd Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Summitforge uses Quality Report Generator to keep the day's work in Riyadh: the main record, the people who pay, the money in SAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SUMM-0210`

This copy is seeded for Saudi Arabia (SAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Summitforge only.

## Books

### Quality Report Generator

Table `b0210_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Opened** (`opened_on`, date)
- **Location** (`location_name`, string)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Quality Report Generator record 1 · Omar Saleh Summitforge · Summitforge · 4030.00
- Quality Report Generator record 2 · Layla Mansour Summitforge · Summitforge · 4054.00
- Quality Report Generator record 3 · Hassan Saleh Summitforge · Summitforge · 4078.00
- Quality Report Generator record 4 · Yara Mansour Summitforge · Summitforge · 4102.00

### Accounts · Quality Report Generator

Table `b0210_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Due** (`due_on`, date)
- **Location** (`location_name`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Quality Report Generator party 1 · Karim Saleh Summitforge · Summitforge · 4041.00
- Quality Report Generator party 2 · Hiba Mansour Summitforge · Summitforge · 4065.00
- Quality Report Generator party 3 · Samir Saleh Summitforge · Summitforge · 4089.00
- Quality Report Generator party 4 · Dina Mansour Summitforge · Summitforge · 4113.00

### Money · Summitforge

Table `b0210_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Quality Report Generator cash 1 · Rashid Saleh Summitforge · Summitforge · 4052.00
- Quality Report Generator cash 2 · Salma Mansour Summitforge · Summitforge · 4076.00
- Quality Report Generator cash 3 · Farid Saleh Summitforge · Summitforge · 4100.00
- Quality Report Generator cash 4 · Amira Mansour Summitforge · Summitforge · 4124.00

### Crew · Riyadh

Table `b0210_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Quality Report Generator crew 1 · Omar Saleh Summitforge · Summitforge · 4063.00
- Quality Report Generator crew 2 · Layla Mansour Summitforge · Summitforge · 4087.00
- Quality Report Generator crew 3 · Hassan Saleh Summitforge · Summitforge · 4111.00
- Quality Report Generator crew 4 · Yara Mansour Summitforge · Summitforge · 4135.00

### Suppliers · Quality Report Generator

Table `b0210_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Quality Report Generator supply 1 · Karim Saleh Summitforge · Summitforge · 4074.00
- Quality Report Generator supply 2 · Hiba Mansour Summitforge · Summitforge · 4098.00
- Quality Report Generator supply 3 · Samir Saleh Summitforge · Summitforge · 4122.00
- Quality Report Generator supply 4 · Dina Mansour Summitforge · Summitforge · 4146.00

### Diary · Summitforge

Table `b0210_diary`.

- **Owner** (`owner_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Quality Report Generator diary 1 · Rashid Saleh Summitforge · Summitforge · 4085.00
- Quality Report Generator diary 2 · Salma Mansour Summitforge · Summitforge · 4109.00
- Quality Report Generator diary 3 · Farid Saleh Summitforge · Summitforge · 4133.00
- Quality Report Generator diary 4 · Amira Mansour Summitforge · Summitforge · 4157.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Summitforge Owner | admin@example.com | password | Every book, settings, and users |
| Omar Saleh Summitforge | manager@quality-report-generator.test | password | Money, crew, and suppliers |
| Layla Mansour Summitforge | staff@quality-report-generator.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Quality Report Generator**. The first sample already there is “Quality Report Generator record 1 · Omar Saleh Summitforge · Summitforge”.
3. The lead checks **Money · Summitforge** and marks what was paid.
4. Crew changes go on **Crew · Riyadh**. Supplier changes go on **Suppliers · Quality Report Generator**.
5. The day closes with a line on **Diary · Summitforge**.
6. Settings is where the owner changes the logo, the Saudi Arabia tax, or the SAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Summitforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Summitforge uses it for the desk assistant: draft a reply, summarize **Diary · Summitforge**, or turn a manufacturing note into a customer message in the language of Saudi Arabia.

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

Summitforge uses it when a SAR document has to print in the script Riyadh actually uses. An invoice prefix `SUMM-0210`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Quality Report Generator stay readable in the local script. A post, a knowledge article, or a record title from **Quality Report Generator** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Summitforge in Riyadh
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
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

