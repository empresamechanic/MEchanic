# Changelog

Todas as mudanças notáveis neste projeto serão documentadas neste arquivo.

O formato é baseado em [Keep a Changelog](https://keepachangelog.com/pt-BR/1.0.0/),
e este projeto adere ao [Semantic Versioning](https://semver.org/lang/pt-BR/).

## [1.0.0] - 2024-12-19

### Adicionado
- Sistema completo de autenticação com Laravel Breeze
- Gestão de usuários (Cliente, Mecânico, Admin)
- Sistema de serviços automotivos
- Chamadas de emergência com localização GPS
- Chat em tempo real entre clientes e mecânicos
- Sistema de avaliações
- Painéis administrativos personalizados
- Upload de fotos de perfil e veículo
- Padrões GoF implementados:
  - Singleton para conexão de banco
  - Factory para criação de usuários
  - Observer para eventos de usuário
  - Strategy para notificações
- Padrão Repository para abstração de dados
- Interface responsiva com Tailwind CSS
- Testes automatizados com PHPUnit
- Configuração para SQLite
- Sistema de seeders e migrações
- Comando personalizado de inicialização

### Funcionalidades
- ✅ Registro e login de usuários
- ✅ Aprovação de mecânicos por admin
- ✅ Catálogo de serviços personalizável
- ✅ Sistema de carrinho de compras
- ✅ Chamadas de emergência
- ✅ Chat cliente-mecânico
- ✅ Sistema de avaliações
- ✅ Painéis de controle
- ✅ Upload de imagens
- ✅ Notificações por email

### Técnico
- Laravel 12.x
- PHP 8.2+
- SQLite database
- Tailwind CSS
- JavaScript vanilla
- Bootstrap components
- Font Awesome icons

### Segurança
- CSRF protection
- Validação de dados
- Sanitização de uploads
- Autenticação segura
- Controle de acesso baseado em roles