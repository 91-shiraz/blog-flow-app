#!/usr/bin/env bash
set -euo pipefail

APP_DIR="${APP_DIR:-/opt/blogflow}"
cd "$APP_DIR"

sudo install -m 0644 deploy/blogflow.service /etc/systemd/system/blogflow.service
sudo chown ubuntu:ubuntu "$APP_DIR/.env"
sudo chmod 0640 "$APP_DIR/.env"
sudo chown -R ubuntu:ubuntu "$APP_DIR/storage" "$APP_DIR/bootstrap/cache"
sudo systemctl daemon-reload
sudo systemctl enable blogflow
bash deploy/deploy.sh
