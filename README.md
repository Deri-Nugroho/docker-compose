# PHP Web App with Docker Compose, Nginx, and MariaDB

A complete e-commerce web application deployment using Docker Compose, featuring PHP 8.2, Nginx as the web server, and MariaDB as the database. This project demonstrates modern DevOps practices for containerized PHP applications.

## 🚀 Tech Stack

- **PHP 8.2** - Latest stable PHP version with FPM (FastCGI Process Manager)
- **Nginx** - High-performance web server and reverse proxy
- **MariaDB** - Open-source relational database (MySQL compatible)
- **Docker Compose** - Multi-container orchestration

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

- **Docker** (version 20.10 or higher)
- **Docker Compose** (version 2.0 or higher)

### Installing Docker on Ubuntu/WSL

```bash
# Update package list
sudo apt update

# Install Docker
sudo apt install docker.io

# Add current user to docker group
sudo usermod -aG docker $USER

# Reboot to apply changes
sudo reboot
```

### Installing Docker on EC2

```bash
# Update package list
sudo apt update

# Install Docker
sudo apt install docker.io

# Add current user to docker group
sudo usermod -aG docker $USER

# Reboot to apply changes
sudo reboot
```

## 🛠️ Project Structure

```
docker-compose/
├── docker-compose.yml          # Main Docker Compose configuration
├── db-load-script.sql          # Database initialization script
├── nginx/
│   ├── Dockerfile              # Nginx container build file
│   └── default.conf            # Nginx configuration
├── php_code/
│   ├── Dockerfile              # PHP container build file
│   └── index.php               # Main PHP application file
└── README.md                   # This file
```

## 🚀 Quick Start

### 1. Clone the Repository

```bash
git clone https://github.com/Deri-Nugroho/docker-compose.git
cd docker-compose
```

### 2. Build and Start Containers

```bash
# Build and start all containers
docker-compose up -d --build

# View running containers
docker ps
```

### 3. Access the Application

Open your web browser and navigate to:
- **Local**: `http://localhost`
- **Remote**: `http://your-server-ip`

You should see the e-commerce product catalog displaying 8 products with prices.

## 📁 Configuration Details

### Docker Compose Services

#### Nginx Service
- **Image**: Built from `./nginx/Dockerfile`
- **Ports**: 80:80
- **Volumes**: Mounts `php_code/` to `/var/www/html/`
- **Network**: Connected to `app-network`

#### PHP Service
- **Image**: Built from `./php_code/Dockerfile` (PHP 8.2-FPM)
- **Port**: Exposes 9000 (FastCGI)
- **Volumes**: Mounts `php_code/` to `/var/www/html/`
- **Network**: Connected to `app-network`

#### MariaDB Service
- **Image**: `mariadb:latest`
- **Environment Variables**:
  - `MYSQL_ROOT_PASSWORD`: mariadb
  - `MYSQL_DATABASE`: ecomdb
  - `MYSQL_USER`: rapidcode
  - `MYSQL_PASSWORD`: rapidcode123
- **Volumes**: 
  - `mysql-data` for persistent storage
  - `db-load-script.sql` for automatic database initialization
- **Network**: Connected to `app-network`

### Database Configuration

The application connects to MariaDB using these credentials:
- **Host**: `db` (Docker service name)
- **Database**: `ecomdb`
- **Username**: `rapidcode`
- **Password**: `rapidcode123`

## 🔧 Common Commands

### Container Management

```bash
# Start containers
docker-compose up -d

# Stop containers
docker-compose down

# Restart containers
docker-compose restart

# View logs
docker-compose logs -f

# View logs for specific service
docker-compose logs -f nginx
docker-compose logs -f php
docker-compose logs -f db
```

### Database Management

```bash
# Access MariaDB container
docker exec -it mariadb-container /bin/bash

# Connect to MariaDB
mariadb -u rapidcode -prapidcode123 ecomdb

# Or connect as root
mariadb -u root -pmariadb
```

### Rebuild Services

```bash
# Rebuild specific service
docker-compose up -d --build php

# Rebuild all services
docker-compose up -d --build
```

## 🧪 Testing the Application

### Verify Nginx
```bash
curl http://localhost
```

### Check PHP Container
```bash
docker exec -it php-container php -v
```

### Check Database Connection
```bash
docker exec -it php-container php -r "
\$conn = new mysqli('db', 'rapidcode', 'rapidcode123', 'ecomdb');
if (\$conn->connect_error) {
    die('Connection failed: ' . \$conn->connect_error);
}
echo 'Database connection successful!';
"
```

## 🐛 Troubleshooting

### Containers Not Starting

```bash
# Check container logs
docker-compose logs

# Check specific service logs
docker-compose logs nginx
docker-compose logs php
docker-compose logs db
```

### Database Connection Issues

1. Ensure MariaDB container is running:
```bash
docker ps | grep mariadb
```

2. Check database initialization:
```bash
docker exec -it mariadb-container mariadb -u root -pmariadb -e "SHOW DATABASES;"
```

3. Verify user exists:
```bash
docker exec -it mariadb-container mariadb -u root -pmariadb -e "SELECT User, Host FROM mysql.user WHERE User='rapidcode';"
```

### Permission Issues

```bash
# Fix file permissions
docker exec -it php-container chown -R www-data:www-data /var/www/html
```

### Port Already in Use

If port 80 is already in use, modify `docker-compose.yml`:
```yaml
ports:
  - "8080:80"  # Change to port 8080
```

Then access the application at `http://localhost:8080`

## 🔄 Updating the Application

### Modify PHP Code
Edit files in `php_code/` directory, then restart PHP container:
```bash
docker-compose restart php
```

### Modify Nginx Configuration
Edit `nginx/default.conf`, then rebuild Nginx:
```bash
docker-compose up -d --build nginx
```

### Update Database
Modify `db-load-script.sql`, then recreate database:
```bash
docker-compose down -v
docker-compose up -d
```

## 📊 Performance Optimization

### PHP-FPM Tuning
Edit `php_code/Dockerfile` to add custom php.ini:
```dockerfile
COPY php.ini /usr/local/etc/php/conf.d/custom.ini
```

### Nginx Caching
Add caching rules in `nginx/default.conf` for better performance.

### Database Optimization
Consider adding indexes to frequently queried columns in your SQL schema.

## 🔒 Security Considerations

- **Change default passwords** in production environments
- **Use environment variables** for sensitive data (consider using `.env` file)
- **Enable HTTPS** using SSL certificates
- **Implement firewall rules** to restrict access
- **Regular updates** of Docker images and dependencies

## 📝 Environment Variables

For production use, create a `.env` file:

```env
MYSQL_ROOT_PASSWORD=your_secure_password
MYSQL_DATABASE=your_database
MYSQL_USER=your_user
MYSQL_PASSWORD=your_user_password
```

Update `docker-compose.yml` to use environment variables:
```yaml
environment:
  MYSQL_ROOT_PASSWORD: ${MYSQL_ROOT_PASSWORD}
  MYSQL_DATABASE: ${MYSQL_DATABASE}
  MYSQL_USER: ${MYSQL_USER}
  MYSQL_PASSWORD: ${MYSQL_PASSWORD}
```

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📄 License

This project is open source and available under the MIT License.

## 👨‍💻 Author

**Deri Nugroho**

## 🙏 Acknowledgments

- Based on the tutorial by [Rapidcode Technologies](https://medium.com/@tech_18484/deploying-a-php-web-app-with-docker-compose-nginx-and-mariadb-d61a84239c0d)
- Docker and Docker Compose documentation
- PHP, Nginx, and MariaDB communities

## 📞 Support

For issues and questions, please open an issue on the GitHub repository.

---

**Note**: This project is intended for educational purposes. For production deployments, ensure proper security measures and configurations are in place.
