# Sistema Mechanic - Plataforma de Serviços Automotivos

## Integrantes do Projeto

- **Juan Pedro** - 22302530
- **Armando Schoenstatt** - 22300171  
- **Enzo Fernandes** - 22301089
- **Luiz Filipe** - 22200819
- **Leticia Braga** - 22300597

## Descrição do Projeto

Sistema web desenvolvido em Laravel para conectar clientes que precisam de serviços automotivos com mecânicos qualificados. A plataforma oferece funcionalidades completas de gerenciamento de usuários, serviços, chamadas de emergência e sistema de avaliações, implementando padrões de projeto GoF e arquitetura orientada a objetos.

## Funcionalidades Implementadas

### 🔐 **Sistema de Autenticação**
- Registro de usuários (Cliente/Mecânico/Admin)
- Login/Logout com redirecionamento baseado no papel
- Verificação de email
- Recuperação de senha
- Gerenciamento de perfil com foto

### 👥 **Gestão de Usuários**
- **Clientes**: Cadastro com dados pessoais e informações do veículo
- **Mecânicos**: Cadastro com currículo, aprovação por admin
- **Administradores**: Gerenciamento completo do sistema

### 🔧 **Serviços Automotivos**
- Catálogo de serviços oferecidos pelos mecânicos
- Preços personalizados por mecânico
- Sistema de carrinho de compras
- Checkout e finalização de serviços

### 🚨 **Chamadas de Emergência**
- Solicitação de atendimento emergencial
- Localização via GPS
- Aceite de chamadas pelos mecânicos
- Acompanhamento em tempo real

### 💬 **Sistema de Chat**
- Comunicação direta cliente-mecânico
- Histórico de mensagens
- Interface responsiva

### ⭐ **Sistema de Avaliações**
- Avaliação de mecânicos pelos clientes
- Histórico de avaliações
- Média de notas por mecânico

### 📊 **Painéis Administrativos**
- **Painel Cliente**: Histórico de serviços, chamadas, chat
- **Painel Mecânico**: Gerenciar serviços, atender chamadas, ganhos
- **Painel Admin**: Aprovar mecânicos, gerenciar usuários

## Padrões de Projeto Implementados (GoF)

### 1. **Singleton** 🔒
**Localização**: `app/Patterns/Singleton/DatabaseConnection.php`

**Justificativa**: Garante uma única instância de conexão com o banco de dados, otimizando recursos e evitando múltiplas conexões desnecessárias.

```php
$connection = DatabaseConnection::getInstance()->getConnection();
```

### 2. **Factory** 🏭
**Localização**: `app/Patterns/Factory/UserFactory.php`

**Justificativa**: Centraliza a criação de diferentes tipos de usuários (Cliente, Mecânico, Admin) com configurações específicas para cada tipo.

```php
$client = UserFactory::createUser('client', $data);
$mechanic = UserFactory::createUser('mechanic', $data);
```

### 3. **Observer** 👁️
**Localização**: `app/Patterns/Observer/UserObserver.php`

**Justificativa**: Monitora eventos do modelo User, executando ações automáticas como envio de emails quando mecânicos se cadastram ou têm status alterado.

```php
// Automaticamente registrado no AppServiceProvider
User::observe(UserObserver::class);
```

### 4. **Strategy** 🎯
**Localização**: `app/Patterns/Strategy/NotificationStrategy.php`

**Justificativa**: Permite alternar entre diferentes estratégias de notificação (Email, SMS) sem modificar o código cliente.

```php
$context = new NotificationContext(new EmailNotificationStrategy());
$context->notify($recipient, $message);
```

## Padrão Repository

**Localização**: `app/Repositories/`

**Justificativa**: Abstrai a camada de persistência, facilitando testes e manutenção do código.

```php
// Interface
interface UserRepositoryInterface
{
    public function find(int $id): ?User;
    public function create(array $data): User;
}

// Implementação
class UserRepository implements UserRepositoryInterface
{
    // Implementação dos métodos
}
```

## Tecnologias Utilizadas

- **Framework**: Laravel 12.x
- **Frontend**: Blade Templates + Tailwind CSS + JavaScript
- **Banco de Dados**: SQLite (desenvolvimento)
- **Autenticação**: Laravel Breeze
- **Email**: Laravel Mail
- **Testes**: PHPUnit
- **Qualidade de Código**: Laravel Pint

## Como Rodar o Projeto

### Pré-requisitos
- PHP 8.2 ou superior
- Composer
- Node.js e NPM

### Passo a Passo

1. **Clone o repositório**
```bash
git clone [URL_DO_REPOSITORIO]
cd projeto/mechanic
```

2. **Instale as dependências PHP**
```bash
composer install
```

3. **Instale as dependências Node.js**
```bash
npm install
```

4. **Configure o ambiente**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configure o banco de dados**
O projeto já está configurado para SQLite. O arquivo de banco será criado automaticamente.

6. **Execute as migrações**
```bash
php artisan migrate
```

7. **Execute os seeders (opcional)**
```bash
php artisan db:seed
```

8. **Compile os assets**
```bash
npm run build
# ou para desenvolvimento:
npm run dev
```

9. **Inicie o servidor**
```bash
php artisan serve
```

10. **Inicialize o sistema (primeira vez)**
```bash
php artisan system:init
```

11. **Acesse o sistema**
- URL: `http://localhost:8000`
- Admin: `admin@gmail.com` / `admin123`

### Comandos Úteis

```bash
# Inicializar sistema (primeira vez)
php artisan system:init

# Executar testes
php artisan test

# Limpar caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear

# Verificar qualidade do código
vendor/bin/pint --test

# Recriar apenas o admin
php artisan db:seed --class=AdminSeeder
```

## Estrutura do Projeto

```
mechanic/
├── app/
│   ├── Http/Controllers/     # Controllers da aplicação
│   ├── Models/              # Modelos Eloquent
│   ├── Patterns/            # Padrões GoF implementados
│   │   ├── Singleton/       # Padrão Singleton
│   │   ├── Factory/         # Padrão Factory
│   │   ├── Observer/        # Padrão Observer
│   │   └── Strategy/        # Padrão Strategy
│   └── Repositories/        # Padrão Repository
├── database/
│   ├── migrations/          # Migrações do banco
│   └── seeders/            # Seeders
├── resources/
│   ├── views/              # Templates Blade
│   ├── css/                # Estilos CSS
│   └── js/                 # JavaScript
├── routes/                 # Definição de rotas
└── tests/                  # Testes automatizados
```

## Status do Projeto

✅ **Funcionalidades Principais**: Implementadas e funcionais  
✅ **Padrões GoF**: 4 padrões implementados corretamente  
✅ **Padrão Repository**: Implementado com interfaces  
✅ **Testes**: Padrões GoF validados (8 testes passando)  
✅ **Banco de Dados**: Configurado com SQLite  
✅ **Interface**: Responsiva e funcional  

## Demonstração

O sistema está totalmente funcional e pode ser demonstrado através de:
- Navegação pelas diferentes interfaces (Cliente/Mecânico/Admin)
- Cadastro e login de usuários
- Criação e gerenciamento de serviços
- Sistema de chat em tempo real
- Chamadas de emergência
- Sistema de avaliações

---

**Desenvolvido como projeto acadêmico - 2024**