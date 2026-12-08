# gcloud_project

A test WordPress (7.1.5) site, set up to run locally with Docker and deploy to Google Cloud.

## What's in here

| Path | Purpose |
|---|---|
| WordPress core (`wp-admin/`, `wp-includes/`, `*.php`) | Unmodified WordPress |
| `wp-config.php` | Reads every setting from environment variables |
| `wp-content/themes/gcloud-simple/` | Custom theme with a simple landing page (`front-page.php`) |
| `Dockerfile` | PHP 8.3 + Apache image, honours `$PORT` for Cloud Run |
| `docker-compose.yml` | Local stack: WordPress + MySQL 8 |
| `.env.example` | Template for `.env` (DB credentials, salts, URL) |

## Run locally

```bash
cp .env.example .env      # then fill in passwords and salts
docker compose up -d --build
```

Open `http://localhost:8080` (or whatever `WP_PORT` is set to), finish the
installer, and the **GCloud Simple** theme is active with its landing page on
the home page.

Stop with `docker compose down` (add `-v` to wipe the database).

## Deploy to Google Cloud (Cloud Run + Cloud SQL)

```bash
gcloud run deploy wordpress --source . --region REGION \
  --add-cloudsql-instances PROJECT:REGION:INSTANCE \
  --set-env-vars WORDPRESS_DB_HOST=localhost:/cloudsql/PROJECT:REGION:INSTANCE,WORDPRESS_DB_NAME=wordpress,WORDPRESS_DB_USER=wordpress \
  --set-secrets WORDPRESS_DB_PASSWORD=wp-db-password:latest
```

Set the `WP_*` salts and `WP_HOME` the same way (Secret Manager for the salts).
Uploads are not persistent on Cloud Run; use a Cloud Storage plugin or a mounted bucket for media.
