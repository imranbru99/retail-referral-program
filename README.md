# Oakworks

Oakworks's Retail Referral Program is the retail record: a customer, a job, a price, and the person who did the work.

![Dashboard of Oakworks](docs/screenshots/dashboard.svg)

Retail Referral Program is the retail desk Oakworks runs in Dubai, United Arab Emirates. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in AED. Tax is seeded as VAT at 5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Oakworks
- Admin at `/admin` with a dashboard that counts every book in AED
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `OAKW-0071`
- Three roles: owner, lead, and floor
- Sample rows that name Oakworks and are not the rows of another app
- Chat on the public site
- United Arab Emirates profile: AED, VAT 5%, timezone Asia/Dubai, locale en_AE, address 171 Sheikh Zayed Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Oakworks uses Retail Referral Program to keep the day's work in Dubai: the main record, the people who pay, the money in AED, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `OAKW-0071`

This copy is seeded for United Arab Emirates (AED, VAT 5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Oakworks only.

## Books

### Retail Referral Program

Table `b0071_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Reference** (`reference_code`, string)
- **Opened** (`opened_on`, date)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Retail Referral Program record 1 · Omar Haddad · Oakworks · 1389.00
- Retail Referral Program record 2 · Layla Qureshi · Oakworks · 1413.00
- Retail Referral Program record 3 · Hassan Haddad · Oakworks · 1437.00
- Retail Referral Program record 4 · Yara Qureshi · Oakworks · 1461.00

### Accounts · Retail Referral Program

Table `b0071_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Last visit** (`last_visit_on`, date)
- **Quantity** (`quantity_count`, int)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Retail Referral Program party 1 · Karim Haddad · Oakworks · 1400.00
- Retail Referral Program party 2 · Hiba Qureshi · Oakworks · 1424.00
- Retail Referral Program party 3 · Samir Haddad · Oakworks · 1448.00
- Retail Referral Program party 4 · Dina Qureshi · Oakworks · 1472.00

### Money · Oakworks

Table `b0071_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Retail Referral Program cash 1 · Rashid Haddad · Oakworks · 1411.00
- Retail Referral Program cash 2 · Salma Qureshi · Oakworks · 1435.00
- Retail Referral Program cash 3 · Farid Haddad · Oakworks · 1459.00
- Retail Referral Program cash 4 · Amira Qureshi · Oakworks · 1483.00

### Crew · Dubai

Table `b0071_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Retail Referral Program crew 1 · Omar Haddad Oakworks · Oakworks · 1422.00
- Retail Referral Program crew 2 · Layla Qureshi Oakworks · Oakworks · 1446.00
- Retail Referral Program crew 3 · Hassan Haddad Oakworks · Oakworks · 1470.00
- Retail Referral Program crew 4 · Yara Qureshi Oakworks · Oakworks · 1494.00

### Suppliers · Retail Referral Program

Table `b0071_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Retail Referral Program supply 1 · Karim Haddad Oakworks · Oakworks · 1433.00
- Retail Referral Program supply 2 · Hiba Qureshi Oakworks · Oakworks · 1457.00
- Retail Referral Program supply 3 · Samir Haddad Oakworks · Oakworks · 1481.00
- Retail Referral Program supply 4 · Dina Qureshi Oakworks · Oakworks · 1505.00

### Diary · Oakworks

Table `b0071_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Retail Referral Program diary 1 · Rashid Haddad Oakworks · Oakworks · 1444.00
- Retail Referral Program diary 2 · Salma Qureshi Oakworks · Oakworks · 1468.00
- Retail Referral Program diary 3 · Farid Haddad Oakworks · Oakworks · 1492.00
- Retail Referral Program diary 4 · Amira Qureshi Oakworks · Oakworks · 1516.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Oakworks Owner | admin@example.com | password | Every book, settings, and users |
| Omar Haddad Oakworks | manager@retail-referral-program.test | password | Money, crew, and suppliers |
| Layla Qureshi Oakworks | staff@retail-referral-program.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail Referral Program**. The first sample already there is “Retail Referral Program record 1 · Omar Haddad · Oakworks”.
3. The lead checks **Money · Oakworks** and marks what was paid.
4. Crew changes go on **Crew · Dubai**. Supplier changes go on **Suppliers · Retail Referral Program**.
5. The day closes with a line on **Diary · Oakworks**.
6. Settings is where the owner changes the logo, the United Arab Emirates tax, or the AED label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Oakworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Oakworks uses it for the desk assistant: draft a reply, summarize **Diary · Oakworks**, or turn a retail note into a customer message in the language of United Arab Emirates.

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

Oakworks uses it when a AED document has to print in the script Dubai actually uses. An invoice prefix `OAKW-0071`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail Referral Program stay readable in the local script. A post, a knowledge article, or a record title from **Retail Referral Program** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Oakworks in Dubai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in AED
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United Arab Emirates and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

