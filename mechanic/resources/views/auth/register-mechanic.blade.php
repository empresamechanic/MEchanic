@extends('layouts.app')

@section('title', 'Cadastro de Mecânico - MEchanic')

@section('content')
<div class="register-modern">
    <div class="container">
        <div class="row justify-content-center min-vh-100 align-items-center py-5">
            <div class="col-lg-6 col-md-8">
                <div class="register-card">
                    <!-- Header -->
                    <div class="register-header">
                        <div class="profile-badge mechanic">
                            <i class="fas fa-wrench"></i>
                        </div>
                        <h2>Cadastro de Mecânico</h2>
                        <p>Preencha seus dados para se tornar um parceiro MEchanic</p>
                        <div class="approval-notice">
                            <i class="fas fa-info-circle"></i>
                            <span>Seu cadastro passará por análise da nossa equipe</span>
                        </div>
                    </div>
                    
                    <!-- Form -->
                    <form action="{{ route('register.mechanic') }}" method="POST" enctype="multipart/form-data" class="register-form">
                        @csrf
                        
                        <div class="form-section">
                            <h6><i class="fas fa-user me-2"></i>Informações Pessoais</h6>
                            
                            <div class="form-group">
                                <label for="name">Nome Completo</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-user"></i>
                                    <input type="text" id="name" name="name" value="{{ old('name') }}" 
                                           class="form-input @error('name') error @enderror" 
                                           placeholder="Digite seu nome completo" required>
                                </div>
                                @error('name') <div class="error-message">{{ $message }}</div> @enderror
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Telefone</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-phone"></i>
                                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" 
                                           class="form-input @error('phone') error @enderror" 
                                           placeholder="(11) 99999-9999" maxlength="15" required>
                                </div>
                                @error('phone') <div class="error-message">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        
                        <div class="form-section">
                            <h6><i class="fas fa-envelope me-2"></i>Acesso à Conta</h6>
                            
                            <div class="form-group">
                                <label for="email">E-mail</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-envelope"></i>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" 
                                           class="form-input @error('email') error @enderror" 
                                           placeholder="seu@email.com" required>
                                </div>
                                @error('email') <div class="error-message">{{ $message }}</div> @enderror
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="password">Senha</label>
                                        <div class="input-wrapper">
                                            <i class="fas fa-lock"></i>
                                            <input type="password" id="password" name="password" 
                                                   class="form-input @error('password') error @enderror" 
                                                   placeholder="Mínimo 8 caracteres" required>
                                        </div>
                                        @error('password') <div class="error-message">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="password_confirmation">Confirmar Senha</label>
                                        <div class="input-wrapper">
                                            <i class="fas fa-lock"></i>
                                            <input type="password" id="password_confirmation" name="password_confirmation" 
                                                   class="form-input" placeholder="Repita a senha" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-section">
                            <h6><i class="fas fa-file-alt me-2"></i>Documentação Profissional</h6>
                            
                            <div class="form-group">
                                <label for="curriculum">Currículo Profissional</label>
                                <div class="file-upload-wrapper">
                                    <input type="file" id="curriculum" name="curriculum" 
                                           class="file-input @error('curriculum') error @enderror" 
                                           accept=".pdf,.doc,.docx" required>
                                    <div class="file-upload-area">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <div class="upload-text">
                                            <strong>Clique para enviar seu currículo</strong>
                                            <span>PDF, DOC ou DOCX (máx. 2MB)</span>
                                        </div>
                                    </div>
                                    <div class="file-name" style="display: none;"></div>
                                </div>
                                @error('curriculum') <div class="error-message">{{ $message }}</div> @enderror
                                <div class="form-help">
                                    <i class="fas fa-info-circle"></i>
                                    Inclua suas experiências, certificações e especializações
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-paper-plane"></i>
                                Enviar Cadastro para Análise
                            </button>
                        </div>
                    </form>
                    
                    <!-- Footer -->
                    <div class="register-footer">
                        <a href="{{ route('register.selection') }}" class="back-link">
                            <i class="fas fa-arrow-left"></i>
                            Voltar à Seleção
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Máscara para telefone
document.getElementById('phone').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length <= 11) {
        value = value.replace(/(\d{2})(\d)/, '($1) $2');
        value = value.replace(/(\d{4,5})(\d{4})$/, '$1-$2');
    }
    e.target.value = value;
});

// Upload de arquivo
document.getElementById('curriculum').addEventListener('change', function(e) {
    const fileName = e.target.files[0]?.name;
    const fileNameDiv = document.querySelector('.file-name');
    const uploadArea = document.querySelector('.file-upload-area');
    
    if (fileName) {
        fileNameDiv.textContent = fileName;
        fileNameDiv.style.display = 'block';
        uploadArea.style.display = 'none';
    } else {
        fileNameDiv.style.display = 'none';
        uploadArea.style.display = 'flex';
    }
});
</script>
@endsection