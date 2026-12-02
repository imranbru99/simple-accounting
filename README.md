# Ledgerline

Ledgerline is one line in a simple ledger: debit or credit, the account, and the amount.

![List of Simple Accounting records in Ledgerline](docs/screenshots/list.svg)

![New Ledger form in Ledgerline](docs/screenshots/form.svg)

![Pocket view of Ledgerline](docs/screenshots/pocket.svg)

Ledgerline is the Simple Accounting for a person in Valencia. The only working list in the admin is **Ledger**. Records live in `ledger_lines`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Ledgerline when they need side written down before the day moves on. Ledgerline is one line in a simple ledger: debit or credit, the account, and the amount. The city on the home page is Valencia because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Ledger, and add a row. Each row is one simple accounting entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Ledgerline screens, not a shared mock. The list shows saved rows. The form shows a new ledger entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Side, Account, Amount, Date.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Side | `side` | select | debit, credit |
| Account | `account` | string | free value |
| Amount | `amount` | decimal | free value |
| Date | `on_date` | date | free value |

- **Side** (`side`) is the select a person fills when they are working in Ledgerline. On the Ledger screen it is not optional decoration. Example: debit.
- **Account** (`account`) is the string a person fills when they are working in Ledgerline. On the Ledger screen it is not optional decoration. Example: Account 1.
- **Amount** (`amount`) is the decimal a person fills when they are working in Ledgerline. On the Ledger screen it is not optional decoration. Example: 18.50.
- **Date** (`on_date`) is the date a person fills when they are working in Ledgerline. On the Ledger screen it is not optional decoration. Example: 2026-12-02.

## A worked week

| Side | Account | Amount | Date |
| --- | --- | --- | --- |
| debit | Account 1 | 18.50 | 2026-12-02 |
| credit | Account 2 | 36.50 | 2026-12-03 |
| debit | Account 3 | 54.50 | 2026-12-04 |

Read the first row as a real entry a person in Valencia would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many ledger rows exist.
3. Open **Ledger**.
4. Create a row. Start with **Side**.
5. Fill Account, Amount, Date.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Ledgerline does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on simple accounting.

## Road ahead

- Export the `ledger_lines` table when a person asks for their own copy.
- Remind Valencia users the day before a dated **Account** falls due.
- Let two people share one Ledgerline login without overwriting each other's last edit.
- Add a quiet weekly email that lists open ledger rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

