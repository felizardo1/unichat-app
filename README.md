# UniChat App

AI-powered academic chatbot for higher education institutions. Students ask questions in a chat; the app answers from institutional PDF documents uploaded by the academic office. Questions that the documents cannot answer are escalated to an administrator, whose answer is added to the knowledge base.

Course project for **Project: Software Engineering (DLMCSPSE01)**, IU International University of Applied Sciences — Mbota Felizardo (92132688).

- **Live application:** [http://13.63.187.162](http://13.63.187.162)
- **Repository:** [<GITHUB_URL>](https://github.com/felizardo1/unichat-app)

---

## Features

| Student | Administrator |
|---|---|
| Log in / log out | Log in / log out |
| Ask questions in the chat | Register student accounts |
| Read answers based on institutional documents | Upload PDF documents |
| View chat history | View and answer pending questions |
| Receive notifications (pending / answered) | Receive notifications for new pending questions |

## Technology stack

Laravel 13 (PHP 8.4) · MySQL 8 (FULLTEXT search) · Blade + Tailwind CSS 4 · DeepSeek API · smalot/pdfparser · Docker Compose

The reasoning behind each choice is in `03-Architecture-documentation/UniChat_Architecture_Documentation.pdf`.

---

## Installation and run (Docker)

**Requirements:** Docker Desktop (or Docker Engine) with Docker Compose v2, and a DeepSeek API key.

### 1. Clone the repository

```bash
git clone [<GITHUB_URL>](https://github.com/felizardo1/unichat-app)
cd unichat-app
```

### 2. Create the environment file

```bash
cp .env.example .env
```

Edit `.env` and set at least:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=http://localhost:8080
APP_KEY=            # see below

DB_DATABASE=unichat
DB_USERNAME=unichat
DB_PASSWORD=secret
DB_ROOT_PASSWORD=rootsecret

DEEPSEEK_API_KEY=your-deepseek-key
```

Generate a value for `APP_KEY` (no local PHP needed):

```bash
docker run --rm php:8.4-cli php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"
```

Paste the output after `APP_KEY=`.

### 3. Build and start

```bash
docker compose -f docker-compose.yml up -d --build
```

On first start the container waits for MySQL, runs the migrations and creates the demo accounts.

### 4. Open the application

<http://localhost:8080>

### Stop

```bash
docker compose -f docker-compose.yml down        # keep data
docker compose -f docker-compose.yml down -v     # also delete database and uploads
```

> **Note:** `-f docker-compose.yml` is used explicitly because Laravel Sail's `compose.yaml` (development setup) also lives in this folder.

---

## Demo accounts

| Role | E-mail | Password |
|---|---|---|
| Administrator | admin@unichat.test | Admin1234! |
| Student | student@unichat.test | Test1234! |

## First steps after installation

1. Log in as **administrator** and upload `tests/fixtures/regulamento_academico.pdf` under *Documents*.
2. Log out and log in as **student**.
3. Ask: *"What is the deadline for submitting the final project?"* → answered from the document.
4. Ask: *"What does lunch cost in the cafeteria?"* → becomes a pending question.
5. Log in as **administrator**, open *Pending questions* and answer it. The student is notified.

---

## Tests

Manual test cases TC01–TC14 with concrete input data are specified in
`02-Requirements/UniChat_Requirements_Specification.pdf`.
The files they use are in `tests/fixtures/`:

| File | Used in | Purpose |
|---|---|---|
| `regulamento_academico.pdf` | TC04, TC08 | Valid 3-page academic regulations document |
| `corrupted_test.pdf` | TC10 | Truncated PDF that cannot be parsed |
| `spreadsheet.xlsx` | TC09 | Non-PDF file that must be rejected |

Automated tests run in the development environment (Laravel Sail), because the production image does not include PHPUnit:

```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan test
```

---

## Repository structure

```
unichat-app/
├── 01-Project-management/          Project profile, methodology, sprint plan
├── 02-Requirements/                Requirements, glossary, test cases
├── 03-Architecture-documentation/  Architecture document and UML diagrams (.puml + .png)
├── app/ … routes/ resources/       Laravel application source code
├── database/seeders/UniChatDemoSeeder.php
├── tests/fixtures/                 Files for reproducing the test cases
├── docker/entrypoint.sh            Container start-up script
├── Dockerfile
├── docker-compose.yml
└── README.md
```

## Known limitations (technical debt)

- **TD01** Keyword-based retrieval (MySQL FULLTEXT); semantic vector search planned.
- **TD02** No automated CI/CD pipeline for the cloud host.
- **TD03** No uptime monitoring for the 98% availability target.
- **TD04** Not load-tested for 500+ simultaneous users.

Details: `03-Architecture-documentation/UniChat_Architecture_Documentation.pdf`, section 9.

## Third-party components

Laravel, Laravel Breeze, smalot/pdfparser, Tailwind CSS, Vite, PHPUnit, Mockery, Faker, Laravel Pint, Laravel Sail, DeepSeek API, MySQL. Versions and links are listed in the architecture documentation, section 7.
