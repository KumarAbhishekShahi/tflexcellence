# Run Engineering Excellence (excellence) locally with Docker

For testing on your own computer with Docker Desktop. Production still runs on cPanel; nothing here changes that.

## Start
```bash
docker compose up --build
```
Open http://localhost:8110 · emails: http://localhost:9010

Change the port if it is taken: `WEB_PORT=9000 docker compose up --build`.

## Services
- `web` — PHP 8.4 + Apache with this site (the same PHP version as the live server)
- `mailpit` — catches every email the app sends; read them at http://localhost:9010

## Sign in and try it
- "Book a discovery call" enquiries go to Mailpit and to /var/www/engineering-excellence-leads/leads.csv in the container.
- The access gate (login screen) is **off** in Docker. To try it, set `TFL_GATE_ENABLED: "1"` in docker-compose.yml and sign in with user `local` and key `local-gate-key`.

## What happens on start
`docker/entrypoint.sh` copies the Docker-only config from `docker/` into place (only if no config exists),
then starts Apache.
Keys the app needs are generated once and kept in the `secrets` volume.

## Useful commands
```bash
docker compose logs -f web        # PHP and Apache errors
docker compose down               # stop (keeps data)
docker compose down -v            # stop and delete the database, uploads and keys
docker compose up --build         # rebuild after changing code
```

## Not in this repository
Real settings and runtime data stay on the server and are git-ignored: `config.php`, `storage/*`, `tfl-gate.config.php`. Make the real ones from the example/sample files next to them (`*.example.php`, `config.sample.php`) when deploying.
