# VPS Deployment (Hostinger/Lightsail)

## 1) Prepare Ubuntu VPS

```bash
chmod +x deploy/vps/setup-server.sh
deploy/vps/setup-server.sh
```

Log out and SSH back in after setup.

## 2) Configure environment

```bash
cp deploy/vps/.env.example deploy/vps/.env
nano deploy/vps/.env
```

Set strong passwords in `.env`.

## 3) Start project

```bash
chmod +x deploy/vps/deploy.sh
deploy/vps/deploy.sh
```

## 4) Verify

```bash
docker compose --env-file deploy/vps/.env -f docker-compose.vps.yml ps
curl http://localhost/
```

## 5) Update app later

```bash
git pull
docker compose --env-file deploy/vps/.env -f docker-compose.vps.yml up -d --build
```

## 6) Stop app

```bash
docker compose --env-file deploy/vps/.env -f docker-compose.vps.yml down
```

The app stays online 24/7 while the VPS is running, even if your laptop is off.
