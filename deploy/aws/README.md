# AWS EC2 Deployment

## 1) Create EC2 Instance

- AMI: Amazon Linux 2023
- Instance type: t3.small (recommended)
- Security Group inbound:
  - 22 (SSH)
  - 80 (HTTP)
  - 443 (HTTPS, optional)

## 2) Upload project to EC2

Example from local machine:

```bash
scp -i /path/to/key.pem -r ./project ec2-user@<EC2_PUBLIC_IP>:/home/ec2-user/startup-app
```

## 3) SSH into EC2

```bash
ssh -i /path/to/key.pem ec2-user@<EC2_PUBLIC_IP>
cd /home/ec2-user/startup-app
```

## 4) Setup Docker once

```bash
chmod +x deploy/aws/setup-ec2-amazon-linux.sh
./deploy/aws/setup-ec2-amazon-linux.sh
```

Logout and login again after setup.

## 5) Configure env

```bash
cp deploy/aws/.env.example deploy/aws/.env
nano deploy/aws/.env
```

Set strong passwords.

## 6) Deploy

```bash
chmod +x deploy/aws/deploy-ec2.sh
./deploy/aws/deploy-ec2.sh
```

## 7) Verify

```bash
docker compose --env-file deploy/aws/.env -f docker-compose.vps.yml ps
curl http://localhost/
```

Then open in browser:

`http://<EC2_PUBLIC_IP>/`

## 8) Update deployment

```bash
git pull
docker compose --env-file deploy/aws/.env -f docker-compose.vps.yml up -d --build
```