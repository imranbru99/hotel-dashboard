# Atlasmill

Atlasmill keeps Hotel Dashboard on one screen so a hospitality team in Karachi can see jobs, stock, and cash together.

![Dashboard of Atlasmill](docs/screenshots/dashboard.svg)

Hotel Dashboard is the hospitality desk Atlasmill runs in Karachi, Pakistan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PKR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Atlasmill
- Admin at `/admin` with a dashboard that counts every book in PKR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ATLA-0555`
- Three roles: owner, lead, and floor
- Sample rows that name Atlasmill and are not the rows of another app
- Chat on the public site
- Pakistan profile: PKR, GST 18%, timezone Asia/Karachi, locale en_PK, address 655 Shahrah-e-Faisal
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Atlasmill uses Hotel Dashboard to keep the day's work in Karachi: the main record, the people who pay, the money in PKR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ATLA-0555`

This copy is seeded for Pakistan (PKR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Atlasmill only.

## Books

### Hotel Dashboard

Table `b0555_record`.

- **Folio** (`folio_no`, string)
- **Room** (`room_code`, string)
- **Checked in** (`checked_in`, bool)
- **Owner** (`owner_name`, string)
- **Source** (`source_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Hotel Dashboard record 1 · Amina Akter Atlasmill · Atlasmill · 985.00
- Hotel Dashboard record 2 · Yusuf Ali Atlasmill · Atlasmill · 1009.00
- Hotel Dashboard record 3 · Noor Akter Atlasmill · Atlasmill · 1033.00
- Hotel Dashboard record 4 · Farid Ali Atlasmill · Atlasmill · 1057.00

### Accounts · Hotel Dashboard

Table `b0555_party`.

- **Guest** (`guest_name`, string)
- **Folio** (`folio_no`, string)
- **Nights** (`nights`, int)
- **Owner** (`owner_name`, string)
- **Handler** (`handler_name`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Hotel Dashboard party 1 · Hana Akter Atlasmill · Atlasmill · 996.00
- Hotel Dashboard party 2 · Imran Ali Atlasmill · Atlasmill · 1020.00
- Hotel Dashboard party 3 · Sadia Akter Atlasmill · Atlasmill · 1044.00
- Hotel Dashboard party 4 · Rahim Ali Atlasmill · Atlasmill · 1068.00

### Money · Atlasmill

Table `b0555_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Money state** (`money_state`, select)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Hotel Dashboard cash 1 · Lamia Akter Atlasmill · Atlasmill · 1007.00
- Hotel Dashboard cash 2 · Kabir Ali Atlasmill · Atlasmill · 1031.00
- Hotel Dashboard cash 3 · Nusrat Akter Atlasmill · Atlasmill · 1055.00
- Hotel Dashboard cash 4 · Tariq Ali Atlasmill · Atlasmill · 1079.00

### Crew · Karachi

Table `b0555_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Hotel Dashboard crew 1 · Amina Akter Atlasmill · Atlasmill · 1018.00
- Hotel Dashboard crew 2 · Yusuf Ali Atlasmill · Atlasmill · 1042.00
- Hotel Dashboard crew 3 · Noor Akter Atlasmill · Atlasmill · 1066.00
- Hotel Dashboard crew 4 · Farid Ali Atlasmill · Atlasmill · 1090.00

### Suppliers · Hotel Dashboard

Table `b0555_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Hotel Dashboard supply 1 · Hana Akter Atlasmill · Atlasmill · 1029.00
- Hotel Dashboard supply 2 · Imran Ali Atlasmill · Atlasmill · 1053.00
- Hotel Dashboard supply 3 · Sadia Akter Atlasmill · Atlasmill · 1077.00
- Hotel Dashboard supply 4 · Rahim Ali Atlasmill · Atlasmill · 1101.00

### Diary · Atlasmill

Table `b0555_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Hotel Dashboard diary 1 · Lamia Akter Atlasmill · Atlasmill · 1040.00
- Hotel Dashboard diary 2 · Kabir Ali Atlasmill · Atlasmill · 1064.00
- Hotel Dashboard diary 3 · Nusrat Akter Atlasmill · Atlasmill · 1088.00
- Hotel Dashboard diary 4 · Tariq Ali Atlasmill · Atlasmill · 1112.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Atlasmill Owner | admin@example.com | password | Every book, settings, and users |
| Amina Akter Atlasmill | manager@hotel-dashboard.test | password | Money, crew, and suppliers |
| Yusuf Ali Atlasmill | staff@hotel-dashboard.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Hotel Dashboard**. The first sample already there is “Hotel Dashboard record 1 · Amina Akter Atlasmill · Atlasmill”.
3. The lead checks **Money · Atlasmill** and marks what was paid.
4. Crew changes go on **Crew · Karachi**. Supplier changes go on **Suppliers · Hotel Dashboard**.
5. The day closes with a line on **Diary · Atlasmill**.
6. Settings is where the owner changes the logo, the Pakistan tax, or the PKR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Atlasmill.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Atlasmill uses it for the desk assistant: draft a reply, summarize **Diary · Atlasmill**, or turn a hospitality note into a customer message in the language of Pakistan.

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

Atlasmill uses it when a PKR document has to print in the script Karachi actually uses. An invoice prefix `ATLA-0555`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Hotel Dashboard stay readable in the local script. A post, a knowledge article, or a record title from **Hotel Dashboard** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Atlasmill in Karachi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this hospitality desk
- Print a Unicode PDF of a record in PKR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Pakistan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

