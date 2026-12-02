# Jyotishnote

Jyotishnote stores a birth detail you were given, the question asked, and the remark you will not pretend is a prediction engine.

![List in Jyotishnote](docs/screenshots/list.svg)

![Form in Jyotishnote](docs/screenshots/form.svg)

![Pocket view of Jyotishnote](docs/screenshots/pocket.svg)

Jyotishnote is a Hinduism desk for **Astrology Hindu Simple**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Notes** and **Families**.

## The work this week

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Jyotishnote, that week is not a banner. You open **Notes** and write **Name** while the date is still true. Jyotishnote stores a birth detail you were given, the question asked, and the remark you will not pretend is a prediction engine.

## Screens

The three pictures are this product. The list shows saved notes rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Name | `client_name` | string | written by the steward |
| Birth detail | `birth_label` | string | written by the steward |
| Asked | `asked_on` | date | written by the steward |
| Question | `question` | string | written by the steward |
| Rashi noted | `rashi` | string | written by the steward |
| Follow up | `follow_up` | bool | written by the steward |
| Remark | `remark` | text | written by the steward |

**Name.** On the Notes form this is the string a steward fills for Jyotishnote. A saved example from the seeder looks like: Name 1.

**Birth detail.** On the Notes form this is the string a steward fills for Jyotishnote. A saved example from the seeder looks like: Birth detail 1.

**Asked.** On the Notes form this is the date a steward fills for Jyotishnote. A saved example from the seeder looks like: 2026-12-02.

**Question.** On the Notes form this is the string a steward fills for Jyotishnote. A saved example from the seeder looks like: Question 1.

**Rashi noted.** On the Notes form this is the string a steward fills for Jyotishnote. A saved example from the seeder looks like: Rashi noted 1.

**Follow up.** On the Notes form this is the bool a steward fills for Jyotishnote. A saved example from the seeder looks like: yes.

**Remark.** On the Notes form this is the text a steward fills for Jyotishnote. A saved example from the seeder looks like: Notes for remark on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Name | Birth detail | Asked | Question | Rashi noted | Follow up | Remark |
| --- | --- | --- | --- | --- | --- | --- |
| Name 1 | Birth detail 1 | 2026-12-02 | Question 1 | Rashi noted 1 | yes | Notes for remark on record 1. |
| Name 2 | Birth detail 2 | 2026-12-03 | Question 2 | Rashi noted 2 | no | Notes for remark on record 2. |
| Name 3 | Birth detail 3 | 2026-12-04 | Question 3 | Rashi noted 3 | yes | Notes for remark on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Notes can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts notes rows and families.
3. Open **Notes**. Edit a seeded row or create one.
4. Fill Name, Birth detail, Asked, Question, Rashi noted, Follow up, Remark.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Honest limits

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Jyotishnote does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `jyotish_notes` when a household asks for its own copy.
- Remind stewards the day before a dated **Birth detail** falls due.
- Let two people edit the same Jyotishnote row without overwriting each other’s last note.
- Keep a weekly digest that lists open notes rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

