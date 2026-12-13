# School Web Project: Programming Languages

A school web project (ESIEE-IT, 2026) by **Oussama Taieb**, built to practise HTML, CSS, JavaScript, PHP and SQL. The site content is in French.

It has two parts:

1. **Learning site**: pages about several programming languages, with a quiz and forms.
2. **Concours** (`Concours/`): a yes/no question contest backed by MySQL. *Scores are not yet saved after a game.*

> **Note:** there is no online demo. To try the project, run it locally by following [Getting started](#getting-started).

## Features

### Learning site

- Pages on Python, HTML/CSS/JavaScript, and Java/JavaFX/C
- Shared stylesheet and navigation bar
- True/false quiz with score and answers saved in `localStorage`, plus a reset button
- Number riddle submitted with `POST` and checked in PHP
- Contact form submitted with `GET`, which suggests a page based on the chosen category
- Newsletter frequency field enabled only if the visitor subscribes

### Concours

- PDO connection configured through environment variables
- Database schema for questions, players and games
- Random question page with Yes/No answers and a result page
- Password-protected admin page listing all questions
- Top 5 scores table

## Project structure

```
.
├── index.html            # Home page
├── python.html           # Python
├── web.html              # HTML / CSS / JavaScript
├── java.html             # Java / JavaFX / C
├── quiz.html             # Quiz and riddle
├── contact.html          # Contact form
├── contact.php           # Contact form handler (GET)
├── devinette.php         # Riddle handler (POST)
├── Script.js             # Quiz and form logic
├── Style.css             # Shared styles
├── img/                  # SVG icons
└── Concours/
    ├── index.php         # Contest home and top 5
    ├── hasard.php        # Random question
    ├── hasard-resultat.php
    ├── admin.php         # Question list
    ├── outils.php        # Database connection
    ├── config.example.php
    └── SQL/
        ├── setup-local.sql # Local database and user
        └── structure.sql   # Tables and sample data
```

## Getting started

### Requirements

- PHP 7.4 or later, with the `pdo_mysql` extension
- MySQL 8 or MariaDB (for the contest only)

### Run the site

```bash
git clone https://github.com/oussamataiebpro-arch/School-Web-Project.git
cd School-Web-Project
php -S localhost:8000
```

Then open <http://localhost:8000>.

### Set up the contest database

```bash
mysql -u root -p -e "source Concours/SQL/setup-local.sql"
mysql -u root -p --default-character-set=utf8mb4 concours -e "source Concours/SQL/structure.sql"
```

Import `structure.sql` only once, as it inserts the sample data.

The admin page requires a password: copy `Concours/config.example.php` to `Concours/config.php` and set `ADMIN_PASS`. Use any username when the browser asks.

Then open <http://localhost:8000/Concours/index.php>.

| Variable           | Default           |
| ------------------ | ----------------- |
| `DB_CONCOURS_HOST` | `127.0.0.1`       |
| `DB_CONCOURS_PORT` | `3306`            |
| `DB_CONCOURS_NAME` | `concours`        |
| `DB_CONCOURS_USER` | `usr_concours`    |
| `DB_CONCOURS_PASS` | `secret_password` |

The default credentials are for local development only.

## Author

**Oussama Taieb**, [@oussamataiebpro-arch](https://github.com/oussamataiebpro-arch)
