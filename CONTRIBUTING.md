# Contribuindo para o Sistema Mechanic

Obrigado por considerar contribuir para o Sistema Mechanic! Este documento fornece diretrizes para contribuições.

## Como Contribuir

### 1. Fork do Projeto
- Faça um fork do repositório
- Clone seu fork localmente
- Configure o repositório upstream

### 2. Configuração do Ambiente
```bash
cd mechanic
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan system:init
```

### 3. Criando uma Branch
```bash
git checkout -b feature/nova-funcionalidade
# ou
git checkout -b fix/correcao-bug
```

### 4. Padrões de Código
- Siga os padrões PSR-12 para PHP
- Use Laravel Pint para formatação: `vendor/bin/pint`
- Mantenha os padrões GoF implementados
- Documente novas funcionalidades

### 5. Testes
- Execute os testes antes de submeter: `php artisan test`
- Adicione testes para novas funcionalidades
- Mantenha cobertura de testes adequada

### 6. Commit
- Use mensagens de commit descritivas
- Prefixos recomendados:
  - `feat:` para novas funcionalidades
  - `fix:` para correções
  - `docs:` para documentação
  - `style:` para formatação
  - `refactor:` para refatoração
  - `test:` para testes

### 7. Pull Request
- Descreva claramente as mudanças
- Referencie issues relacionadas
- Aguarde revisão do código

## Estrutura do Projeto

### Padrões GoF Implementados
- **Singleton**: `app/Patterns/Singleton/`
- **Factory**: `app/Patterns/Factory/`
- **Observer**: `app/Patterns/Observer/`
- **Strategy**: `app/Patterns/Strategy/`

### Arquitetura
- **Controllers**: `app/Http/Controllers/`
- **Models**: `app/Models/`
- **Repositories**: `app/Repositories/`
- **Views**: `resources/views/`

## Reportando Bugs

1. Verifique se o bug já foi reportado
2. Use o template de issue para bugs
3. Inclua informações do ambiente
4. Forneça passos para reproduzir

## Sugerindo Funcionalidades

1. Verifique se já existe uma issue similar
2. Use o template de issue para funcionalidades
3. Descreva o caso de uso
4. Explique o benefício esperado

## Código de Conduta

- Seja respeitoso com outros contribuidores
- Mantenha discussões construtivas
- Foque no código, não na pessoa
- Aceite feedback construtivo

## Dúvidas?

Abra uma issue com a tag `question` ou entre em contato com a equipe de desenvolvimento.