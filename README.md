# Orchardline

Orchardline keeps Client Segment Transport on one screen so a transport team in Lagos can see jobs, stock, and cash together.

![Dashboard of Orchardline](docs/screenshots/dashboard.svg)

Client Segment Transport is the transport desk Orchardline runs in Lagos, Nigeria. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NGN. Tax is seeded as VAT at 7.5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Orchardline
- Admin at `/admin` with a dashboard that counts every book in NGN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ORCH-0491`
- Three roles: owner, lead, and floor
- Sample rows that name Orchardline and are not the rows of another app
- Chat on the public site
- Nigeria profile: NGN, VAT 7.5%, timezone Africa/Lagos, locale en_NG, address 591 Adeola Odeku
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Orchardline uses Client Segment Transport to keep the day's work in Lagos: the main record, the people who pay, the money in NGN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ORCH-0491`

This copy is seeded for Nigeria (NGN, VAT 7.5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Orchardline only.

## Books

### Client Segment Transport

Table `b0491_record`.

- **Unit** (`unit_code`, string)
- **Plate** (`plate_no`, string)
- **Delivered** (`delivered`, bool)
- **Due** (`due_on`, date)
- **Quantity** (`quantity_count`, int)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Client Segment Transport record 1 · Amara Okeke Orchardline · Orchardline · 4569.00
- Client Segment Transport record 2 · Chika Mwangi Orchardline · Orchardline · 4593.00
- Client Segment Transport record 3 · Kwame Okeke Orchardline · Orchardline · 4617.00
- Client Segment Transport record 4 · Amina Mwangi Orchardline · Orchardline · 4641.00

### Accounts · Client Segment Transport

Table `b0491_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Priority** (`priority_band`, select)
- **Handler** (`handler_name`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Client Segment Transport party 1 · Jelani Okeke Orchardline · Orchardline · 4580.00
- Client Segment Transport party 2 · Zuri Mwangi Orchardline · Orchardline · 4604.00
- Client Segment Transport party 3 · Kofi Okeke Orchardline · Orchardline · 4628.00
- Client Segment Transport party 4 · Ayo Mwangi Orchardline · Orchardline · 4652.00

### Money · Orchardline

Table `b0491_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Client Segment Transport cash 1 · Imani Okeke Orchardline · Orchardline · 4591.00
- Client Segment Transport cash 2 · Thabo Mwangi Orchardline · Orchardline · 4615.00
- Client Segment Transport cash 3 · Nia Okeke Orchardline · Orchardline · 4639.00
- Client Segment Transport cash 4 · Sefu Mwangi Orchardline · Orchardline · 4663.00

### Crew · Lagos

Table `b0491_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Client Segment Transport crew 1 · Amara Okeke Orchardline · Orchardline · 4602.00
- Client Segment Transport crew 2 · Chika Mwangi Orchardline · Orchardline · 4626.00
- Client Segment Transport crew 3 · Kwame Okeke Orchardline · Orchardline · 4650.00
- Client Segment Transport crew 4 · Amina Mwangi Orchardline · Orchardline · 4674.00

### Suppliers · Client Segment Transport

Table `b0491_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Client Segment Transport supply 1 · Jelani Okeke Orchardline · Orchardline · 4613.00
- Client Segment Transport supply 2 · Zuri Mwangi Orchardline · Orchardline · 4637.00
- Client Segment Transport supply 3 · Kofi Okeke Orchardline · Orchardline · 4661.00
- Client Segment Transport supply 4 · Ayo Mwangi Orchardline · Orchardline · 4685.00

### Diary · Orchardline

Table `b0491_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Client Segment Transport diary 1 · Imani Okeke Orchardline · Orchardline · 4624.00
- Client Segment Transport diary 2 · Thabo Mwangi Orchardline · Orchardline · 4648.00
- Client Segment Transport diary 3 · Nia Okeke Orchardline · Orchardline · 4672.00
- Client Segment Transport diary 4 · Sefu Mwangi Orchardline · Orchardline · 4696.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Orchardline Owner | admin@example.com | password | Every book, settings, and users |
| Amara Okeke Orchardline | manager@client-segment-transport.test | password | Money, crew, and suppliers |
| Chika Mwangi Orchardline | staff@client-segment-transport.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Client Segment Transport**. The first sample already there is “Client Segment Transport record 1 · Amara Okeke Orchardline · Orchardline”.
3. The lead checks **Money · Orchardline** and marks what was paid.
4. Crew changes go on **Crew · Lagos**. Supplier changes go on **Suppliers · Client Segment Transport**.
5. The day closes with a line on **Diary · Orchardline**.
6. Settings is where the owner changes the logo, the Nigeria tax, or the NGN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Orchardline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Orchardline uses it for the desk assistant: draft a reply, summarize **Diary · Orchardline**, or turn a transport note into a customer message in the language of Nigeria.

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

Orchardline uses it when a NGN document has to print in the script Lagos actually uses. An invoice prefix `ORCH-0491`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Client Segment Transport stay readable in the local script. A post, a knowledge article, or a record title from **Client Segment Transport** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Orchardline in Lagos
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in NGN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nigeria and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

