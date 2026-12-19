# BlogFlow backend deployment

The backend pipeline deploys the Laravel/Blade monolith to the backend EC2.
The frontend EC2/Nginx repository proxies public traffic to this application.

## Jenkins parameters

- `BACKEND_SSH_TARGET`: `ubuntu@<backend-public-or-reachable-ip>`
- `APP_BACKEND_URL`: backend health/smoke-test URL
- `DB_HOST`: private RDS address
- `DB_DATABASE`
- `DB_USERNAME`
- `APP_URL`: frontend URL

## Jenkins credentials

- `app-ssh-credential`: SSH private key
- `blogflow-db-password`: RDS password
- `blogflow-app-key`: Laravel `APP_KEY`

No credential values are stored in the Jenkinsfile or Git.

## Remote prerequisites

- PHP 8.2+, Composer, Node/npm
- MySQL PHP extensions
- `www-data` and `/opt/blogflow`
- sudo permission for Jenkins SSH user
- systemd

The pipeline copies `deploy/blogflow.service`, enables `blogflow`, runs migrations,
optimizes Laravel and verifies the systemd service is active.

## Smoke test

```bash
curl --fail http://<backend>/health
```
