#!/usr/bin/env bash
set -euo pipefail

echo "Installing Docker on Amazon Linux 2023..."
sudo dnf update -y
sudo dnf install -y docker

sudo systemctl enable --now docker
sudo usermod -aG docker ec2-user

sudo mkdir -p /usr/libexec/docker/cli-plugins
sudo curl -SL https://github.com/docker/compose/releases/download/v2.39.2/docker-compose-linux-x86_64 -o /usr/libexec/docker/cli-plugins/docker-compose
sudo chmod +x /usr/libexec/docker/cli-plugins/docker-compose

echo "Docker version:"
docker --version || sudo docker --version

echo "Docker Compose version:"
docker compose version || sudo docker compose version

echo "Opening HTTP and HTTPS in firewall (if firewalld is used)..."
if systemctl is-active --quiet firewalld; then
  sudo firewall-cmd --permanent --add-service=http
  sudo firewall-cmd --permanent --add-service=https
  sudo firewall-cmd --reload
fi

echo "Done. Log out and log back in so docker group permissions apply."