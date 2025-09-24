@extends('layouts.app')

@section('title', 'Cadastro de Cliente - MEchanic')

@section('content')
<div class="register-modern">
    <div class="container">
        <div class="row justify-content-center min-vh-100 align-items-center py-5">
            <div class="col-lg-6 col-md-8">
                <div class="register-card">
                    <!-- Header -->
                    <div class="register-header">
                        <div class="profile-badge client">
                            <i class="fas fa-car"></i>
                        </div>
                        <h2>Cadastro de Cliente</h2>
                        <p>Preencha seus dados para começar a usar o MEchanic</p>
                    </div>
                    
                    <!-- Form -->
                    <form action="{{ route('register.client') }}" method="POST" class="register-form">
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
                            
                            <div class="row">
                                <div class="col-md-6">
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
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="cpf">CPF</label>
                                        <div class="input-wrapper">
                                            <i class="fas fa-id-card"></i>
                                            <input type="text" id="cpf" name="cpf" value="{{ old('cpf') }}" 
                                                   class="form-input @error('cpf') error @enderror" 
                                                   placeholder="000.000.000-00" maxlength="14" required>
                                        </div>
                                        @error('cpf') <div class="error-message">{{ $message }}</div> @enderror
                                    </div>
                                </div>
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
                            <h6><i class="fas fa-car me-2"></i>Informações do Veículo</h6>
                            
                            <div class="form-group">
                                <label for="car_model">Modelo do Carro</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-car"></i>
                                    <input type="text" id="car_model" name="car_model" value="{{ old('car_model') }}" 
                                           class="form-input @error('car_model') error @enderror" 
                                           placeholder="Ex: Honda Civic 2020" required>
                                </div>
                                @error('car_model') <div class="error-message">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-user-plus"></i>
                                Criar Conta de Cliente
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
// Máscaras de formatação
document.getElementById('phone').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length <= 11) {
        value = value.replace(/(\d{2})(\d)/, '($1) $2');
        value = value.replace(/(\d{4,5})(\d{4})$/, '$1-$2');
    }
    e.target.value = value;
});

document.getElementById('cpf').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    value = value.replace(/(\d{3})(\d)/, '$1.$2');
    value = value.replace(/(\d{3})(\d)/, '$1.$2');
    value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    e.target.value = value;
});
</script>
@endsection