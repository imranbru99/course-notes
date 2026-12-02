# Coursenote

Coursenote ties a note to a course, a lesson number, and the assignment it serves.

![List of Course Notes records in Coursenote](docs/screenshots/list.svg)

![New Course form in Coursenote](docs/screenshots/form.svg)

![Pocket view of Coursenote](docs/screenshots/pocket.svg)

Coursenote is the Course Notes for a person in Lagos. The only working list in the admin is **Course**. Records live in `course_notes`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Coursenote when they need course written down before the day moves on. Coursenote ties a note to a course, a lesson number, and the assignment it serves. The city on the home page is Lagos because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Course, and add a row. Each row is one course notes entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Coursenote screens, not a shared mock. The list shows saved rows. The form shows a new course entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Course, Lesson, Note, Assignment.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Course | `course` | string | free value |
| Lesson | `lesson_no` | int | free value |
| Note | `note` | text | free value |
| Assignment | `assignment` | string | free value |

- **Course** (`course`) is the string a person fills when they are working in Coursenote. On the Course screen it is not optional decoration. Example: Course 1.
- **Lesson** (`lesson_no`) is the int a person fills when they are working in Coursenote. On the Course screen it is not optional decoration. Example: 3.
- **Note** (`note`) is the text a person fills when they are working in Coursenote. On the Course screen it is not optional decoration. Example: Notes for note on record 1..
- **Assignment** (`assignment`) is the string a person fills when they are working in Coursenote. On the Course screen it is not optional decoration. Example: Assignment 1.

## A worked week

| Course | Lesson | Note | Assignment |
| --- | --- | --- | --- |
| Course 1 | 3 | Notes for note on record 1. | Assignment 1 |
| Course 2 | 7 | Notes for note on record 2. | Assignment 2 |
| Course 3 | 11 | Notes for note on record 3. | Assignment 3 |

Read the first row as a real entry a person in Lagos would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many course rows exist.
3. Open **Course**.
4. Create a row. Start with **Course**.
5. Fill Lesson, Note, Assignment.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Coursenote does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on course notes.

## Road ahead

- Export the `course_notes` table when a person asks for their own copy.
- Remind Lagos users the day before a dated **Lesson** falls due.
- Let two people share one Coursenote login without overwriting each other's last edit.
- Add a quiet weekly email that lists open course rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

