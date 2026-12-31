# Student Workshop Registration · WT Assignment 2

Valid registrations are saved to the `registrations` table in PostgreSQL. Set
`DATABASE_URL` to a PostgreSQL connection URL before running the app. The
Docker image includes the PHP PDO PostgreSQL driver. The table is created on
the first successful submission. The public confirmation displays the submitted
details, and the Render database provides access to saved rows through a SQL client.
The free Render database expires after 30 days. Export the rows or upgrade
before expiry if they need to be kept.

This lab assignment uses HTML, CSS, JavaScript, jQuery and PHP to collect workshop registration details and display them in the browser after successful submission. The assignment also requires hosting on a PHP-enabled cloud platform. The form includes workshop descriptions and a live count for the optional reason. PHP saves successful submissions in PostgreSQL.

## Project files

```text
WT_Assignment_2/
├── .dockerignore
├── .gitignore
├── Dockerfile
├── index.html
├── style.css
├── form.js
├── submit.php
├── README.md
└── vendor/
    ├── jquery.min.js
    └── jquery-license.txt
```

## Run on Windows with XAMPP

1. Extract the project folder into C:\xampp\htdocs so that index.html is at C:\xampp\htdocs\WT_Assignment_2\index.html.
2. Start Apache in the XAMPP Control Panel.
3. Open http://localhost/WT_Assignment_2/ in your browser. If Apache uses another port, include it in the URL.

## Run with the PHP development server

Use a supported PHP 8.x release. Open a terminal in the project folder and run:

```sh
php -l submit.php
php -S 127.0.0.1:8000
```

Open <http://127.0.0.1:8000/>. Press Ctrl+C in the terminal when finished.

## Run locally with Docker

```sh
docker build --pull -t wt-assignment-2 .
docker run --rm -p 127.0.0.1:10000:10000 wt-assignment-2
```

Open <http://127.0.0.1:10000/> and submit fictional details. Press Ctrl+C to stop the container. The image uses PHP 8.4 with Apache, serves `index.html` at `/`, and sends PHP errors to the server logs while keeping them out of browser responses.

## Deploy to Render

1. Keep this folder at `assingment/Assignment-2` in the existing `sem5wdlab` repository. The Dockerfile and `vendor/` directory must remain together here.
2. In Render, create a **Web Service** from the `sem5wdlab` GitHub repository. Select branch `main`, choose **Docker** as the runtime and **Free** as the instance type, and set **Root Directory** to `assingment/Assignment-2`. Use `./Dockerfile` and leave **Docker Command** blank. Apache listens on `0.0.0.0` using Render's `PORT` value, which defaults to `10000`. Link the PostgreSQL database as the `DATABASE_URL` environment variable. [Render Web Services](https://render.com/docs/web-services) · [Docker on Render](https://render.com/docs/docker)
3. Set the HTTP health check path to `/`. Once the service is live, open the assigned HTTPS URL and submit fictional details. Check that the confirmation is styled and displays all six values. [Render health checks](https://render.com/docs/health-checks)

Render's Free Web Service spins down after 15 minutes without inbound traffic, so the next request can take about a minute. [Render Free plan limits](https://render.com/docs/free)

## Explain in the viva

- **HTML** builds the form. The action points to submit.php. POST puts the fields in the request body, and each input's name identifies a value in PHP.
- **CSS** styles the form and confirmation page and adjusts the layout on small screens. A definition list pairs each field label with its submitted value.
- **JavaScript** uses getElementById, addEventListener and textContent to update the character counter when the input event fires.
- **jQuery** uses the bundled 4.1.0 release with its MIT license. It listens for `change`, reads `data-hint` from the selected option and updates the description with `.text()`.
- **PHP** reads `$_POST`, checks the values, and returns the confirmation page or a validation page with HTTP `422`. `htmlspecialchars()` displays submitted markup as ordinary text.
- **Validation** starts in the browser with required fields, input types, length limits and patterns. PHP checks every submission independently. The reason counter and PHP use the same length rules, so an emoji such as 😀 counts as two units and a line break counts as one.
