# Mindcheck

Mindcheck is a short check: a feeling word, a score, and whether you want to talk to someone.

![List of Mental Health Check records in Mindcheck](docs/screenshots/list.svg)

![New Mind form in Mindcheck](docs/screenshots/form.svg)

![Pocket view of Mindcheck](docs/screenshots/pocket.svg)

Mindcheck is the Mental Health Check for a person in Penang. The only working list in the admin is **Mind**. Records live in `mind_checks`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Mindcheck when they need date written down before the day moves on. Mindcheck is a short check: a feeling word, a score, and whether you want to talk to someone. The city on the home page is Penang because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Mind, and add a row. Each row is one mental health check entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Mindcheck screens, not a shared mock. The list shows saved rows. The form shows a new mind entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Date, Feeling, Score, Want to talk.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Date | `for_date` | date | free value |
| Feeling | `feeling` | string | free value |
| Score | `score` | int | free value |
| Want to talk | `want_talk` | bool | free value |
| Note | `note` | text | free value |

- **Date** (`for_date`) is the date a person fills when they are working in Mindcheck. On the Mind screen it is not optional decoration. Example: 2026-12-02.
- **Feeling** (`feeling`) is the string a person fills when they are working in Mindcheck. On the Mind screen it is not optional decoration. Example: Feeling 1.
- **Score** (`score`) is the int a person fills when they are working in Mindcheck. On the Mind screen it is not optional decoration. Example: 3.
- **Want to talk** (`want_talk`) is the bool a person fills when they are working in Mindcheck. On the Mind screen it is not optional decoration. Example: yes.
- **Note** (`note`) is the text a person fills when they are working in Mindcheck. On the Mind screen it is not optional decoration. Example: Notes for note on record 1..

## Sample entries

| Date | Feeling | Score | Want to talk | Note |
| --- | --- | --- | --- | --- |
| 2026-12-02 | Feeling 1 | 3 | yes | Notes for note on record 1. |
| 2026-12-03 | Feeling 2 | 7 | no | Notes for note on record 2. |
| 2026-12-04 | Feeling 3 | 11 | yes | Notes for note on record 3. |

Read the first row as a real entry a person in Penang would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many mind rows exist.
3. Open **Mind**.
4. Create a row. Start with **Date**.
5. Fill Feeling, Score, Want to talk, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Mindcheck does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on mental health check.

## Later

- Export the `mind_checks` table when a person asks for their own copy.
- Remind Penang users the day before a dated **Feeling** falls due.
- Let two people share one Mindcheck login without overwriting each other's last edit.
- Add a quiet weekly email that lists open mind rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

