# 🚗 Sistema Mechanic - Plataforma de Serviços Automotivos

[![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

## 👥 Integrantes do Projeto

- **Juan Pedro** - 22302530
- **Armando Schoenstatt** - 22300171  
- **Enzo Fernandes** - 22301089
- **Luiz Filipe** - 22200819
- **Leticia Braga** - 22300597

## 📋 Descrição

Sistema web desenvolvido em Laravel para conectar clientes que precisam de serviços automotivos com mecânicos qualificados. A plataforma oferece funcionalidades completas de gerenciamento de usuários, serviços, chamadas de emergência e sistema de avaliações, implementando padrões de projeto GoF.

## ✨ Funcionalidades

### 🔐 Autenticação
- Registro de usuários (Cliente/Mecânico/Admin)
- Login/Logout com redirecionamento baseado no papel
- Recuperação de senha e verificação de email
- Gerenciamento de perfil com upload de foto

### 🔧 Serviços
- Catálogo de serviços personalizável por mecânico
- Sistema de preços dinâmicos
- Carrinho de compras e checkout

### 🚨 Emergências
- Solicitação de atendimento emergencial
- Localização via GPS
- Aceite de chamadas em tempo real

### 💬 Comunicação
- Chat direto cliente-mecânico
- Histórico de mensagens
- Interface responsiva

### ⭐ Avaliações
- Sistema de rating para mecânicos
- Histórico de avaliações
- Média de notas

## 🏗️ Padrões de Projeto (GoF)

### Singleton 🔒
```php
$connection = DatabaseConnection::getInstance()->getConnection();
```

### Factory 🏭
```php
$client = UserFactory::createUser('client', $data);
$mechanic = UserFactory::createUser('mechanic', $data);
```

### Observer 👁️
```php
User::observe(UserObserver::class);
```

### Strategy 🎯
```php
$context = new NotificationContext(new EmailNotificationStrategy());
$context->notify($recipient, $message);
```

## 🚀 Instalação

### Pré-requisitos
- PHP 8.2+
- Composer
- Node.js & NPM

### Passos

```bash
# Clone o repositório
git clone https://github.com/seu-usuario/sistema-mechanic.git
cd sistema-mechanic/mechanic

# Instale dependências
composer install
npm install

# Configure ambiente
cp .env.example .env
php artisan key:generate

# Configure banco de dados
php artisan migrate
php artisan system:init

# Compile assets
npm run build

# Inicie servidor
php artisan serve
```

### 🔑 Acesso Inicial
- URL: `http://localhost:8000`
- Admin: `admin@gmail.com` / `admin123`

## 🧪 Testes

```bash
# Executar todos os testes
php artisan test

# Verificar qualidade do código
vendor/bin/pint --test
```

## 📁 Estrutura

```
mechanic/
├── app/
│   ├── Http/Controllers/     # Controllers
│   ├── Models/              # Modelos Eloquent
│   ├── Patterns/            # Padrões GoF
│   └── Repositories/        # Padrão Repository
├── database/
│   ├── migrations/          # Migrações
│   └── seeders/            # Seeders
├── resources/views/         # Templates Blade
└── tests/                  # Testes automatizados
```

## 🛠️ Tecnologias

- **Backend**: Laravel 12.x, PHP 8.2+
- **Frontend**: Blade, Tailwind CSS, JavaScript
- **Database**: SQLite
- **Auth**: Laravel Breeze
- **Tests**: PHPUnit

## 📊 Status

✅ Funcionalidades principais implementadas  
✅ Padrões GoF validados (4 padrões)  
✅ Testes automatizados (8 testes passando)  
✅ Interface responsiva  
✅ Banco de dados configurado  

## 🤝 Contribuindo

Leia [CONTRIBUTING.md](CONTRIBUTING.md) para detalhes sobre nosso código de conduta e processo de submissão de pull requests.

## 📄 Licença

Este projeto está licenciado sob a Licença MIT - veja [LICENSE](LICENSE) para detalhes.

## 🎓 Projeto Acadêmico

Desenvolvido como projeto acadêmico - 2024