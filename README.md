# QuickPOS – Landing Page (CS4002 Semester Project)

A responsive, PHP-powered marketing landing page for **QuickPOS**, a fictional Point of Sale product.
It is a landing page, not a full POS application. Built for CS4002 Fundamentals of Software Project
Management, FAST-NUCES Chiniot-Faisalabad, Fall 2026.

| | |
|---|---|
| **Group ID** | `3291` |
| **Member 1** | `Mudassar Nawaz` – `22F-3291` – GitHub `@<username>` |
| **Member 2** | `Muhammad Asad Asghar` – `22F-3390` – GitHub `@<username>` |
| **Jira project** | `https://recruitax.atlassian.net/jira/software/projects/QP/boards/100/backlog` |
| **Repository** | `https://github.com/MudassarNawaz/QuickPOS-3291.git` |

## Features

- Sticky header with the QuickPOS brand, Features / Pricing / Contact links, a Sign Up CTA and a mobile menu
- Hero section with headline, sub-heading, **Get Started** CTA and a POS software mockup built in HTML/CSS
- Four feature cards: Inventory, Analytics, Customers, Integrations
- Basic / Pro / Enterprise pricing. Each CTA jumps to the contact form with that plan pre-filled in the message.
- Contact form (Name, Email, Message, `POST`) with **server-side PHP validation**, clear error messages,
  kept input and a thank-you page
- Footer with copyright, links and social-link placeholders
- Responsive at 375px, 768px and 1280px with no horizontal scrolling

## Technologies

PHP 8.1+ · HTML5 · CSS3 (no framework) · vanilla JavaScript · GitHub Actions · Jira Software (free)

## Project structure

```
index.php                 Landing page (assembles the sections)
contact.php               Handles the form POST: validates, then redirects
thank-you.php             Shown after a valid submission
src/ContactValidator.php  Validation logic (pure function, unit-tested)
partials/                 header, hero, features, pricing, contact, footer
assets/css/style.css      All styles (mobile-first)
assets/js/main.js         Mobile menu toggle
tests/                    Automated tests (plain PHP, no Composer needed)
.github/workflows/ci.yml  CI: PHP syntax check + tests
```

## Run locally

You need PHP 8.1 or newer (`php -v`). No database, email server or Composer is needed.

```bash
git clone <repo-url>
cd QuickPOS-<GROUP-ID>
php -S localhost:8000
```

Open <http://localhost:8000> in your browser.

**XAMPP alternative:** copy the folder into `C:\xampp\htdocs\`, start Apache and open
`http://localhost/QuickPOS-<GROUP-ID>/`.

### How the contact form works

1. The form posts to `contact.php`.
2. `validate_contact()` in `src/ContactValidator.php` trims the input and checks:
   - name: required, at most 100 characters
   - email: required, valid format (`filter_var(..., FILTER_VALIDATE_EMAIL)`)
   - message: required, 10–2000 characters
3. **Invalid:** the errors and typed values are saved in the session, and the user is redirected back to
   `index.php#contact`, which shows a message under each field.
4. **Valid:** the submission is simulated (nothing is stored or emailed), and the user is redirected to `thank-you.php`.

The form has `novalidate`, so the browser does not block bad input. That shows the PHP validation really
runs on the server.

## Testing

```bash
php tests/run_tests.php
```

Expected output: `9 tests, 9 passed, 0 failed` and exit code `0`. A failing assertion prints `FAIL`
and exits with `1`, which fails the CI job.

The tests cover: empty name, whitespace-only name, missing email, invalid email formats, empty message,
too-short message, valid input accepted, trimming, and all errors reported together.

PHP syntax check (the same command CI runs):

```bash
find . -name "*.php" -not -path "./vendor/*" -exec php -l {} \;
```

## Continuous Integration

`.github/workflows/ci.yml` runs on GitHub's free `ubuntu-latest` runner:

- **Triggers:** pushes to `main`, `feature/**` and `bugfix/**`, plus pull requests targeting `main`
- **Steps:** checkout → set up PHP 8.2 → `php -l` on every `.php` file → `php tests/run_tests.php`
- Any syntax error or failing test turns the run red.

Results are in the repository's **Actions** tab.

## Workflow

- Jira Scrum project with Epics → Stories/Tasks → Subtasks, and two one-week sprints
- One branch per Jira issue: `feature/QP-12-pricing-section`, `bugfix/QP-21-mobile-menu-overlap`
- Commit messages start with the Jira key: `QP-12: Add pricing cards`
- Every change reaches `main` through a Pull Request reviewed by the other member, with CI passing
