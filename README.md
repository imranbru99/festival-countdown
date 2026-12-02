# Tithicount

Tithicount watches one coming festival, the tithi it depends on, and the days you still have to prepare the house.

![List in Tithicount](docs/screenshots/list.svg)

![Form in Tithicount](docs/screenshots/form.svg)

![Pocket view of Tithicount](docs/screenshots/pocket.svg)

Tithicount is a Hinduism desk for **Festival Countdown**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Countdown** and **Families**.

## The work this week

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Tithicount, that week is not a banner. You open **Countdown** and write **Festival** while the date is still true. Tithicount watches one coming festival, the tithi it depends on, and the days you still have to prepare the house.

## Screens

The three pictures are this product. The list shows saved countdown rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Festival | `festival_name` | string | written by the steward |
| Expected | `expected_on` | date | written by the steward |
| Tithi | `tithi_name` | string | written by the steward |
| Days left | `days_left` | int | written by the steward |
| House ready | `ready` | bool | written by the steward |
| City | `city_name` | string | written by the steward |
| Preparation | `prep` | text | written by the steward |

**Festival.** On the Countdown form this is the string a steward fills for Tithicount. A saved example from the seeder looks like: Festival 1.

**Expected.** On the Countdown form this is the date a steward fills for Tithicount. A saved example from the seeder looks like: 2026-12-02.

**Tithi.** On the Countdown form this is the string a steward fills for Tithicount. A saved example from the seeder looks like: Tithi 1.

**Days left.** On the Countdown form this is the int a steward fills for Tithicount. A saved example from the seeder looks like: 3.

**House ready.** On the Countdown form this is the bool a steward fills for Tithicount. A saved example from the seeder looks like: yes.

**City.** On the Countdown form this is the string a steward fills for Tithicount. A saved example from the seeder looks like: City 1.

**Preparation.** On the Countdown form this is the text a steward fills for Tithicount. A saved example from the seeder looks like: Notes for preparation on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Festival | Expected | Tithi | Days left | House ready | City | Preparation |
| --- | --- | --- | --- | --- | --- | --- |
| Festival 1 | 2026-12-02 | Tithi 1 | 3 | yes | City 1 | Notes for preparation on record 1. |
| Festival 2 | 2026-12-03 | Tithi 2 | 7 | no | City 2 | Notes for preparation on record 2. |
| Festival 3 | 2026-12-04 | Tithi 3 | 11 | yes | City 3 | Notes for preparation on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Countdown can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts countdown rows and families.
3. Open **Countdown**. Edit a seeded row or create one.
4. Fill Festival, Expected, Tithi, Days left, House ready, City, Preparation.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Honest limits

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Tithicount does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `festival_watches` when a household asks for its own copy.
- Remind stewards the day before a dated **Expected** falls due.
- Let two people edit the same Tithicount row without overwriting each other’s last note.
- Keep a weekly digest that lists open countdown rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

