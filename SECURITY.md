# Security Policy

## Supported Versions

| Version | Supported          |
| ------- | ------------------ |
| 1.0.x   | :white_check_mark: |

## Reporting a Vulnerability

Se você descobrir uma vulnerabilidade de segurança no Sistema Mechanic, por favor nos informe de forma responsável:

### Como Reportar

1. **NÃO** abra uma issue pública para vulnerabilidades de segurança
2. Envie um email para: [security@mechanic.com] (substitua pelo email real)
3. Inclua o máximo de informações possível:
   - Descrição da vulnerabilidade
   - Passos para reproduzir
   - Impacto potencial
   - Versão afetada

### O que Esperar

- Confirmação de recebimento em 48 horas
- Avaliação inicial em 7 dias
- Atualizações regulares sobre o progresso
- Crédito público (se desejado) após correção

### Diretrizes

- Dê tempo razoável para correção antes da divulgação pública
- Não acesse dados que não são seus
- Não execute ataques que possam prejudicar o serviço
- Não divulgue a vulnerabilidade até que seja corrigida

## Configurações de Segurança

### Ambiente de Produção

- Sempre use HTTPS
- Configure `APP_DEBUG=false`
- Use senhas fortes para banco de dados
- Configure CORS adequadamente
- Mantenha dependências atualizadas

### Autenticação

- Use senhas fortes
- Implemente rate limiting
- Configure sessões seguras
- Use CSRF protection

Obrigado por ajudar a manter o Sistema Mechanic seguro!