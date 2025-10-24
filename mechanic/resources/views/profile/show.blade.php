@extends('layouts.app')

@section('title', 'Meu Perfil')

@section('content')
<div class="profile-modern">
    <div class="container-fluid px-4">
        <!-- Header de Navegação -->
        <div class="profile-nav">
            @if(auth()->user()->role === 'mechanic')
                <a href="{{ route('dashboard.mechanic') }}" class="back-btn-modern">
                    <i class="fas fa-arrow-left"></i>
                    <span>Voltar ao Painel</span>
                </a>
            @elseif(auth()->user()->role === 'admin')
                <a href="{{ route('dashboard.admin') }}" class="back-btn-modern">
                    <i class="fas fa-arrow-left"></i>
                    <span>Voltar ao Painel</span>
                </a>
            @else
                <a href="{{ route('dashboard.client') }}" class="back-btn-modern">
                    <i class="fas fa-arrow-left"></i>
                    <span>Voltar ao Painel</span>
                </a>
            @endif
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header do Perfil Moderno -->
                <div class="profile-header-modern">
                    <div class="profile-background"></div>
                    <div class="profile-content">
                        <div class="profile-avatar-modern">
                            <div class="avatar-container">
                                @if($user->profile_photo)
                                    <img src="{{ asset($user->profile_photo) }}" alt="Foto do Perfil">
                                @else
                                    <div class="avatar-placeholder-modern">
                                        <i class="fas fa-user"></i>
                                    </div>
                                @endif
                                <button class="change-photo-modern" data-bs-toggle="modal" data-bs-target="#photoModal">
                                    <i class="fas fa-camera"></i>
                                </button>
                            </div>
                        </div>
                        <div class="profile-info-modern">
                            <h1>{{ $user->name }}</h1>
                            <p class="profile-email">{{ $user->email }}</p>
                            <div class="profile-badges">
                                <span class="role-badge {{ $user->role }}">
                                    @if($user->role === 'client')
                                        <i class="fas fa-car"></i>
                                    @elseif($user->role === 'mechanic')
                                        <i class="fas fa-wrench"></i>
                                    @else
                                        <i class="fas fa-user-shield"></i>
                                    @endif
                                    {{ ucfirst($user->role) }}
                                </span>
                                <span class="status-badge active">
                                    <i class="fas fa-check-circle"></i>
                                    Ativo
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert-modern success">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <!-- Formulário de Atualização Moderno -->
                <div class="profile-form-modern">
                    <div class="form-header">
                        <h2><i class="fas fa-edit me-2"></i>Atualizar Informações</h2>
                        <p>Mantenha seus dados sempre atualizados</p>
                    </div>
                    
                    <form method="POST" action="{{ route('profile.update') }}" class="modern-form">
                        @csrf
                        @method('PATCH')
                        
                        <div class="form-section">
                            <h6><i class="fas fa-user me-2"></i>Informações Pessoais</h6>
                            
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="name">Nome Completo</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-user"></i>
                                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="email">E-mail</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-envelope"></i>
                                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        @if($user->role === 'client')
                            <div class="form-section">
                                <h6><i class="fas fa-car me-2"></i>Informações do Veículo</h6>
                                
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label for="phone">Telefone</label>
                                        <div class="input-wrapper">
                                            <i class="fas fa-phone"></i>
                                            <input type="tel" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" placeholder="(11) 99999-9999">
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="car_year">Ano do Carro</label>
                                        <div class="input-wrapper">
                                            <i class="fas fa-calendar"></i>
                                            <input type="number" name="car_year" id="car_year" value="{{ old('car_year', $user->car_year) }}" min="1900" max="{{ date('Y') + 1 }}" placeholder="2020">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label for="car_model">Modelo do Carro</label>
                                        <div class="input-wrapper">
                                            <i class="fas fa-car"></i>
                                            <input type="text" name="car_model" id="car_model" value="{{ old('car_model', $user->car_model) }}" placeholder="Honda Civic 2020">
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="car_plate">Placa do Carro</label>
                                        <div class="input-wrapper">
                                            <i class="fas fa-id-card"></i>
                                            <input type="text" name="car_plate" id="car_plate" value="{{ old('car_plate', $user->car_plate) }}" placeholder="ABC-1234">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="form-actions">
                            <button type="submit" class="btn-save-modern">
                                <i class="fas fa-save"></i>
                                <span>Salvar Alterações</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Zona de Perigo Moderna -->
                <div class="danger-zone-modern">
                    <div class="danger-header">
                        <h3><i class="fas fa-exclamation-triangle me-2"></i>Zona de Perigo</h3>
                        <p>Ações irreversíveis que afetam permanentemente sua conta</p>
                    </div>
                    
                    <div class="danger-content">
                        <div class="danger-info">
                            <h5>Excluir Conta</h5>
                            <p>Todos os seus dados serão permanentemente removidos. Esta ação não pode ser desfeita.</p>
                        </div>
                        <button class="btn-danger-modern" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="fas fa-trash"></i>
                            <span>Excluir Conta</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para alterar foto -->
<div class="modal fade" id="photoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-camera me-2"></i>Alterar Foto do Perfil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('profile.photo') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body text-center">
                    <div class="upload-area" id="uploadArea">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Clique ou arraste uma imagem aqui</p>
                        <input type="file" id="photo" name="photo" accept="image/jpeg,image/jpg,image/png,image/gif,image/bmp,image/webp" required>
                    </div>
                    <div id="preview" class="mt-3" style="display: none;">
                        <img id="previewImg" src="" alt="Preview" class="preview-image">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar Foto</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de confirmação de exclusão -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Confirmar Exclusão</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <p>Digite sua senha para confirmar a exclusão da conta:</p>
                    <input type="password" name="password" class="form-control" placeholder="Sua senha" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Excluir Conta</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('photo').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('preview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

// Handle form submission
document.querySelector('#photoModal form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Salvando...';
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Erro: ' + data.message);
        }
    })
    .catch(error => {
        alert('Erro ao fazer upload da foto');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Salvar Foto';
    });
});
</script>
<style>
@media (max-width: 992px) {
    .profile-content {
        flex-direction: column;
        text-align: center;
        gap: 1.5rem;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .danger-content {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
}

@media (max-width: 768px) {
    .container-fluid {
        padding-left: 10px;
        padding-right: 10px;
    }
    
    .profile-header-modern {
        padding: 2rem 1.5rem;
    }
    
    .profile-info-modern h1 {
        font-size: 2rem;
    }
    
    .profile-badges {
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .profile-form-modern {
        padding: 2rem 1.5rem;
    }
    
    .form-header h2 {
        font-size: 1.5rem;
    }
    
    .danger-zone-modern {
        padding: 1.5rem;
    }
    
    .danger-header h3 {
        font-size: 1.3rem;
    }
    
    .modal-dialog {
        margin: 1rem;
    }
}

@media (max-width: 576px) {
    .back-btn-modern {
        padding: 0.6rem 1.2rem;
        font-size: 0.9rem;
    }
    
    .profile-header-modern {
        padding: 1.5rem 1rem;
    }
    
    .avatar-container {
        width: 100px;
        height: 100px;
    }
    
    .change-photo-modern {
        width: 35px;
        height: 35px;
    }
    
    .profile-info-modern h1 {
        font-size: 1.8rem;
    }
    
    .profile-email {
        font-size: 1rem;
    }
    
    .role-badge,
    .status-badge {
        padding: 0.4rem 0.8rem;
        font-size: 0.8rem;
    }
    
    .profile-form-modern {
        padding: 1.5rem 1rem;
    }
    
    .form-header h2 {
        font-size: 1.3rem;
    }
    
    .form-section h6 {
        font-size: 0.9rem;
    }
    
    .modern-form input {
        padding: 0.8rem 0.8rem 0.8rem 2.5rem;
        font-size: 0.9rem;
    }
    
    .modern-form .input-wrapper i {
        left: 0.8rem;
        font-size: 0.9rem;
    }
    
    .btn-save-modern {
        padding: 0.8rem 2rem;
        font-size: 1rem;
    }
    
    .danger-zone-modern {
        padding: 1rem;
    }
    
    .danger-header h3 {
        font-size: 1.2rem;
    }
    
    .danger-info h5 {
        font-size: 1rem;
    }
    
    .btn-danger-modern {
        padding: 0.6rem 1.2rem;
        font-size: 0.9rem;
    }
    
    .modal-dialog {
        margin: 0.5rem;
    }
    
    .modal-content {
        border-radius: 15px;
    }
    
    .upload-area {
        padding: 1.5rem;
    }
    
    .upload-area i {
        font-size: 2.5rem;
    }
}

@media (max-width: 480px) {
    .profile-info-modern h1 {
        font-size: 1.6rem;
    }
    
    .form-header h2 {
        font-size: 1.2rem;
    }
    
    .form-header p {
        font-size: 0.9rem;
    }
    
    .danger-header h3 {
        font-size: 1.1rem;
    }
    
    .danger-header p {
        font-size: 0.9rem;
    }
    
    .btn-save-modern {
        padding: 0.7rem 1.5rem;
        font-size: 0.95rem;
    }
    
    .btn-danger-modern {
        padding: 0.5rem 1rem;
        font-size: 0.85rem;
    }
}
</style>
@endsection