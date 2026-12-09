# QuickPOS Landing Page

A responsive, PHP-based marketing landing page for the fictional **QuickPOS** Point of Sale product.
Semester project for **CS4002 - Fundamentals of Software Project Management** (FAST-NUCES Chiniot-Faisalabad, BCS-9C, Fall 2026).

- **Group ID:** 3399-3421-3449 (roll numbers; no separate group ID was issued)
- **Jira project:** QuickPOS - 3399-3421-3449 (key `QP`) - https://f223399.atlassian.net/jira/software/projects/QP/boards/34
- **Repository:** https://github.com/alyrraza/QuickPOS-3399-3421-3449

## Team

| Name | Roll No. | GitHub |
|---|---|---|
| Mirza Ali Raza | 22F-3399 | [@alyrraza](https://github.com/alyrraza) |
| Abdullah Farooq | 22F-3421 | [@abdullahfarooq-19](https://github.com/abdullahfarooq-19) |
| Muhammad Urva Shareef | 22F-3449 | [@urvasb3](https://github.com/urvasb3) |

## Technologies

PHP 8.x (no framework, no database), HTML5, CSS3 (responsive, no build step), vanilla JavaScript,
GitHub Actions for CI, Jira Scrum for planning.

## Project structure

```
index.php                  Page shell, loads the section partials
thank-you.php              Simulated success page after a valid contact submission
includes/header.php        Navigation and header (Epic QP-1)
includes/hero.php          Hero with POS mockup (Epic QP-2)
includes/features.php      Feature cards (Epic QP-3)
includes/pricing.php       Basic / Pro / Enterprise plans (Epic QP-4)
includes/contact.php       Contact form markup (Epic QP-5)
includes/validation.php    validate_contact(): pure, testable validation logic
includes/contact_handler.php  Handles the POST, redirects on success
includes/footer.php        Footer (Epic QP-6)
assets/css, assets/js      Styles and scripts
tests/run.php              Automated tests for the contact form validation (Epic QP-7)
.github/workflows/ci.yml   GitHub Actions workflow
```

## Run locally

Requirements: PHP 8.1 or newer on your PATH (`php -v`). No database, mail server or Composer is needed.

```bash
git clone https://github.com/alyrraza/QuickPOS-3399-3421-3449.git
cd QuickPOS-3399-3421-3449
php -S localhost:8000
```

Open <http://localhost:8000>. Submit the contact form with empty/invalid fields to see server-side validation
messages, and with valid values to be redirected to the thank-you page.

## Testing and CI

Run the automated tests locally (exit code 0 = all passed, 1 = at least one failed):

```bash
php tests/run.php
```

Check PHP syntax of every file (what CI runs):

```bash
find . -name '*.php' -print0 | xargs -0 -n1 php -l
```

The GitHub Actions workflow (`.github/workflows/ci.yml`) runs on pushes to `feature/**` and `bugfix/**` branches,
on pushes to `main`, and on pull requests targeting `main`. It checks out the code, installs PHP 8.3 on
`ubuntu-latest`, runs `php -l` on all `.php` files and then `php tests/run.php`. A syntax error or a failed
assertion makes the job fail.

## Workflow conventions

- One Jira issue per branch: `feature/QP-<n>-short-name` or `bugfix/QP-<n>-short-name`.
- Commit messages start with the Jira key, for example `QP-16: Add server-side email validation`.
- All work reaches `main` through a pull request that mentions the Jira key, passes CI and is reviewed by a teammate.
