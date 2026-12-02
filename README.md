# Billclient

Billclient groups work for one client in a period, with hours and a total.

![List of Client Billing records in Billclient](docs/screenshots/list.svg)

![New Billing form in Billclient](docs/screenshots/form.svg)

![Pocket view of Billclient](docs/screenshots/pocket.svg)

Billclient is the Client Billing for a person in Montreal. The only working list in the admin is **Billing**. Records live in `client_bills`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Billclient when they need client written down before the day moves on. Billclient groups work for one client in a period, with hours and a total. The city on the home page is Montreal because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Billing, and add a row. Each row is one client billing entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Billclient screens, not a shared mock. The list shows saved rows. The form shows a new billing entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Client, Period, Hours, Total.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Client | `client` | string | free value |
| Period | `period` | string | free value |
| Hours | `hours` | decimal | free value |
| Total | `total` | decimal | free value |

- **Client** (`client`) is the string a person fills when they are working in Billclient. On the Billing screen it is not optional decoration. Example: Client 1.
- **Period** (`period`) is the string a person fills when they are working in Billclient. On the Billing screen it is not optional decoration. Example: Period 1.
- **Hours** (`hours`) is the decimal a person fills when they are working in Billclient. On the Billing screen it is not optional decoration. Example: 18.50.
- **Total** (`total`) is the decimal a person fills when they are working in Billclient. On the Billing screen it is not optional decoration. Example: 18.50.

## Sample entries

| Client | Period | Hours | Total |
| --- | --- | --- | --- |
| Client 1 | Period 1 | 18.50 | 18.50 |
| Client 2 | Period 2 | 36.50 | 36.50 |
| Client 3 | Period 3 | 54.50 | 54.50 |

Read the first row as a real entry a person in Montreal would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many billing rows exist.
3. Open **Billing**.
4. Create a row. Start with **Client**.
5. Fill Period, Hours, Total.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Billclient does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on client billing.

## Later

- Export the `client_bills` table when a person asks for their own copy.
- Remind Montreal users the day before a dated **Period** falls due.
- Let two people share one Billclient login without overwriting each other's last edit.
- Add a quiet weekly email that lists open billing rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

