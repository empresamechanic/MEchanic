<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Novo Cadastro de Mecânico</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #000; color: #FFD700; padding: 20px; text-align: center; }
        .content { background: #f9f9f9; padding: 20px; }
        .info-row { margin-bottom: 10px; }
        .label { font-weight: bold; color: #000; }
        .footer { background: #000; color: #FFD700; padding: 15px; text-align: center; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>MEchanic</h1>
            <h2>Novo Cadastro de Mecânico</h2>
        </div>
        
        <div class="content">
            <p>Um novo mecânico se cadastrou na plataforma MEchanic e aguarda aprovação:</p>
            
            <div class="info-row">
                <span class="label">Nome:</span> {{ $mechanic->name }}
            </div>
            
            <div class="info-row">
                <span class="label">E-mail:</span> {{ $mechanic->email }}
            </div>
            
            <div class="info-row">
                <span class="label">Telefone:</span> {{ $mechanic->phone }}
            </div>
            
            <div class="info-row">
                <span class="label">Data do Cadastro:</span> {{ $mechanic->created_at->format('d/m/Y H:i') }}
            </div>
            
            @if($mechanic->curriculum_path)
                <p><strong>Currículo anexado:</strong> Sim (arquivo em anexo)</p>
            @else
                <p><strong>Currículo anexado:</strong> Não</p>
            @endif
            
            <hr style="margin: 20px 0;">
            
            <p><strong>Próximos passos:</strong></p>
            <ol>
                <li>Revisar o currículo anexado</li>
                <li>Verificar as qualificações do candidato</li>
                <li>Aprovar ou rejeitar o cadastro no sistema</li>
            </ol>
        </div>
        
        <div class="footer">
            <p>MEchanic - Sua Oficina Digital</p>
            <p>Este é um e-mail automático, não responda.</p>
        </div>
    </div>
</body>
</html>