# 🚀 Guia de Deploy - Sistema Mechanic

## Preparação para Produção

### 1. Configuração do Servidor

#### Requisitos Mínimos
- PHP 8.2+
- Composer
- Node.js 18+
- Nginx/Apache
- MySQL/PostgreSQL (recomendado para produção)

#### Extensões PHP Necessárias
```bash
php-mbstring
php-xml
php-ctype
php-json
php-tokenizer
php-openssl
php-pdo
php-mysql
php-gd
```

### 2. Deploy no Servidor

```bash
# Clone o repositório
git clone https://github.com/seu-usuario/sistema-mechanic.git
cd sistema-mechanic/mechanic

# Instalar dependências
composer install --optimize-autoloader --no-dev
npm install
npm run build

# Configurar permissões
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chown -R www-data:www-data storage
chown -R www-data:www-data bootstrap/cache
```

### 3. Configuração de Ambiente

```bash
# Copiar e configurar .env
cp .env.example .env

# Gerar chave da aplicação
php artisan key:generate

# Configurar cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 4. Configuração do .env para Produção

```env
APP_NAME="Sistema Mechanic"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://seu-dominio.com

# Database (MySQL/PostgreSQL)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mechanic_db
DB_USERNAME=mechanic_user
DB_PASSWORD=senha_segura

# Mail (configurar com seu provedor)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=seu-email@gmail.com
MAIL_PASSWORD=sua-senha-app
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="seu-email@gmail.com"
MAIL_FROM_NAME="Sistema Mechanic"

# Session
SESSION_DRIVER=database
SESSION_LIFETIME=120

# Cache
CACHE_STORE=database
```

### 5. Banco de Dados

```bash
# Executar migrações
php artisan migrate --force

# Executar seeders
php artisan db:seed --force

# Inicializar sistema
php artisan system:init
```

### 6. Configuração do Nginx

```nginx
server {
    listen 80;
    server_name seu-dominio.com;
    root /var/www/sistema-mechanic/mechanic/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 7. SSL com Let's Encrypt

```bash
# Instalar Certbot
sudo apt install certbot python3-certbot-nginx

# Obter certificado
sudo certbot --nginx -d seu-dominio.com

# Renovação automática
sudo crontab -e
# Adicionar: 0 12 * * * /usr/bin/certbot renew --quiet
```

### 8. Monitoramento e Logs

```bash
# Configurar log rotation
sudo nano /etc/logrotate.d/laravel

# Conteúdo:
/var/www/sistema-mechanic/mechanic/storage/logs/*.log {
    daily
    missingok
    rotate 52
    compress
    delaycompress
    notifempty
    create 644 www-data www-data
}
```

### 9. Backup Automático

```bash
#!/bin/bash
# Script de backup - salvar como backup.sh

DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups/mechanic"
DB_NAME="mechanic_db"
DB_USER="mechanic_user"
DB_PASS="senha_segura"

# Criar diretório de backup
mkdir -p $BACKUP_DIR

# Backup do banco de dados
mysqldump -u$DB_USER -p$DB_PASS $DB_NAME > $BACKUP_DIR/db_$DATE.sql

# Backup dos arquivos
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/sistema-mechanic/mechanic/storage/app/public

# Manter apenas os últimos 7 backups
find $BACKUP_DIR -name "*.sql" -mtime +7 -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +7 -delete
```

### 10. Checklist de Segurança

- [ ] APP_DEBUG=false
- [ ] Firewall configurado
- [ ] SSL/HTTPS ativo
- [ ] Senhas fortes
- [ ] Backup automático
- [ ] Logs monitorados
- [ ] Atualizações regulares
- [ ] Permissões corretas

### 11. Comandos de Manutenção

```bash
# Limpar caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Otimizar para produção
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Verificar status
php artisan about
```

## Deploy com Docker (Opcional)

### Dockerfile
```dockerfile
FROM php:8.2-fpm

# Instalar dependências
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# Instalar extensões PHP
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Configurar diretório de trabalho
WORKDIR /var/www

# Copiar arquivos
COPY . .

# Instalar dependências
RUN composer install --optimize-autoloader --no-dev

# Configurar permissões
RUN chown -R www-data:www-data /var/www
RUN chmod -R 755 /var/www/storage

EXPOSE 9000
CMD ["php-fpm"]
```

### docker-compose.yml
```yaml
version: '3.8'
services:
  app:
    build: .
    container_name: mechanic-app
    restart: unless-stopped
    working_dir: /var/www
    volumes:
      - ./:/var/www
    networks:
      - mechanic

  nginx:
    image: nginx:alpine
    container_name: mechanic-nginx
    restart: unless-stopped
    ports:
      - "80:80"
    volumes:
      - ./:/var/www
      - ./docker/nginx:/etc/nginx/conf.d
    networks:
      - mechanic

  db:
    image: mysql:8.0
    container_name: mechanic-db
    restart: unless-stopped
    environment:
      MYSQL_DATABASE: mechanic_db
      MYSQL_ROOT_PASSWORD: root_password
      MYSQL_PASSWORD: user_password
      MYSQL_USER: mechanic_user
    volumes:
      - dbdata:/var/lib/mysql
    networks:
      - mechanic

networks:
  mechanic:
    driver: bridge

volumes:
  dbdata:
    driver: local
```