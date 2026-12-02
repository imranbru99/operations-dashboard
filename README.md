# Opspulse

Opspulse is a day's operations: orders open, late, and the blocker on the floor.

![List of Operations Dashboard records in Opspulse](docs/screenshots/list.svg)

![New Ops form in Opspulse](docs/screenshots/form.svg)

![Pocket view of Opspulse](docs/screenshots/pocket.svg)

Opspulse is the Operations Dashboard for a person in Osaka. The only working list in the admin is **Ops**. Records live in `ops_pulses`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Opspulse when they need date written down before the day moves on. Opspulse is a day's operations: orders open, late, and the blocker on the floor. The city on the home page is Osaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Ops, and add a row. Each row is one operations dashboard entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Opspulse screens, not a shared mock. The list shows saved rows. The form shows a new ops entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Date, Open, Late, Blocker.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Date | `for_date` | date | free value |
| Open | `open_orders` | int | free value |
| Late | `late` | int | free value |
| Blocker | `blocker` | string | free value |

- **Date** (`for_date`) is the date a person fills when they are working in Opspulse. On the Ops screen it is not optional decoration. Example: 2026-12-02.
- **Open** (`open_orders`) is the int a person fills when they are working in Opspulse. On the Ops screen it is not optional decoration. Example: 3.
- **Late** (`late`) is the int a person fills when they are working in Opspulse. On the Ops screen it is not optional decoration. Example: 3.
- **Blocker** (`blocker`) is the string a person fills when they are working in Opspulse. On the Ops screen it is not optional decoration. Example: Blocker 1.

## Three saved records

| Date | Open | Late | Blocker |
| --- | --- | --- | --- |
| 2026-12-02 | 3 | 3 | Blocker 1 |
| 2026-12-03 | 7 | 7 | Blocker 2 |
| 2026-12-04 | 11 | 11 | Blocker 3 |

Read the first row as a real entry a person in Osaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many ops rows exist.
3. Open **Ops**.
4. Create a row. Start with **Date**.
5. Fill Open, Late, Blocker.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Opspulse does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on operations dashboard.

## What ships next

- Export the `ops_pulses` table when a person asks for their own copy.
- Remind Osaka users the day before a dated **Open** falls due.
- Let two people share one Opspulse login without overwriting each other's last edit.
- Add a quiet weekly email that lists open ops rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

