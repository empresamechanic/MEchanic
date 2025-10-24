@extends('layouts.app')

@section('title', 'Painel Administrativo')

@section('content')
<div class="admin-modern">
    <div class="container-fluid px-4">
        <!-- Header Moderno -->
        <div class="admin-header-modern">
            <div class="header-content">
                <div class="admin-brand">
                    <img src="{{ asset('logo-mechanic.png') }}" alt="MEchanic" class="admin-logo">
                    <div class="admin-info">
                        <h1>Painel Administrativo</h1>
                        <p>Bem-vindo, <strong>{{ Auth::user()->name }}</strong></p>
                    </div>
                </div>
                <div class="header-actions">
                    <div class="admin-menu">
                        <button class="menu-btn" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt me-2"></i>Sair
                                    </button>
                                </form>
                            </li>
                        </ul>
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

        <!-- Dashboard Stats -->
        <div class="stats-grid">
            <div class="stat-card-modern users">
                <div class="stat-background"></div>
                <div class="stat-content">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-data">
                        <h3>{{ $totalUsers }}</h3>
                        <p>Total de Usuários</p>
                        <div class="stat-trend">
                            <i class="fas fa-arrow-up"></i>
                            <span>Ativos na plataforma</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="stat-card-modern mechanics">
                <div class="stat-background"></div>
                <div class="stat-content">
                    <div class="stat-icon">
                        <i class="fas fa-wrench"></i>
                    </div>
                    <div class="stat-data">
                        <h3>{{ $totalMechanics }}</h3>
                        <p>Mecânicos</p>
                        <div class="stat-trend">
                            <i class="fas fa-tools"></i>
                            <span>Profissionais cadastrados</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="stat-card-modern pending">
                <div class="stat-background"></div>
                <div class="stat-content">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-data">
                        <h3>{{ $pendingMechanics }}</h3>
                        <p>Aguardando Aprovação</p>
                        <div class="stat-trend">
                            <i class="fas fa-hourglass-half"></i>
                            <span>Requer atenção</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="stat-card-modern clients">
                <div class="stat-background"></div>
                <div class="stat-content">
                    <div class="stat-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <div class="stat-data">
                        <h3>{{ $totalClients }}</h3>
                        <p>Clientes</p>
                        <div class="stat-trend">
                            <i class="fas fa-user-check"></i>
                            <span>Usuários ativos</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mecânicos Pendentes -->
        @if($pendingMechanicsList->count() > 0)
        <div class="section-modern">
            <div class="section-header">
                <h2><i class="fas fa-user-clock me-2"></i>Aprovações Pendentes</h2>
                <p>Mecânicos aguardando análise de cadastro</p>
            </div>
            
            <div class="pending-mechanics">
                @foreach($pendingMechanicsList as $mechanic)
                <div class="mechanic-card">
                    <div class="mechanic-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="mechanic-info">
                        <h4>{{ $mechanic->name }}</h4>
                        <p class="email">{{ $mechanic->email }}</p>
                        <p class="phone">{{ $mechanic->phone }}</p>
                        <p class="date">Cadastrado em {{ $mechanic->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="mechanic-curriculum">
                        @if($mechanic->curriculum_path)
                            <a href="{{ route('admin.view-curriculum', $mechanic->id) }}" target="_blank" class="curriculum-btn">
                                <i class="fas fa-file-pdf"></i>
                                <span>Ver Currículo</span>
                            </a>
                        @else
                            <span class="no-curriculum">Sem currículo</span>
                        @endif
                    </div>
                    <div class="mechanic-actions">
                        <form method="POST" action="{{ route('admin.approve', $mechanic->id) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="action-btn approve">
                                <i class="fas fa-check"></i>
                                Aprovar
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.reject', $mechanic->id) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="action-btn reject" onclick="return confirm('Tem certeza que deseja rejeitar este mecânico?')">
                                <i class="fas fa-times"></i>
                                Rejeitar
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Todos os Usuários -->
        <div class="section-modern">
            <div class="section-header">
                <h2><i class="fas fa-users me-2"></i>Gerenciar Usuários</h2>
                <p>Visão geral de todos os usuários da plataforma</p>
            </div>
            
            <div class="users-table-modern">
                <div class="table-container">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>Usuário</th>
                                <th>Contato</th>
                                <th>Tipo</th>
                                <th>Status</th>
                                <th>Cadastro</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allUsers as $user)
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar-small">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div class="user-details">
                                            <strong>{{ $user->name }}</strong>
                                            <small>ID: {{ $user->id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="contact-info">
                                        <div class="email">{{ $user->email }}</div>
                                        @if($user->phone)
                                            <div class="phone">{{ $user->phone }}</div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="role-badge {{ $user->role }}">
                                        @if($user->role === 'admin')
                                            <i class="fas fa-user-shield"></i>
                                        @elseif($user->role === 'mechanic')
                                            <i class="fas fa-wrench"></i>
                                        @else
                                            <i class="fas fa-car"></i>
                                        @endif
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge {{ $user->status }}">
                                        @if($user->status === 'active')
                                            <i class="fas fa-check-circle"></i>
                                        @elseif($user->status === 'pending')
                                            <i class="fas fa-clock"></i>
                                        @else
                                            <i class="fas fa-times-circle"></i>
                                        @endif
                                        {{ ucfirst($user->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="date-info">
                                        <strong>{{ $user->created_at->format('d/m/Y') }}</strong>
                                        <small>{{ $user->created_at->format('H:i') }}</small>
                                    </div>
                                </td>
                                <td>
                                    @if($user->role !== 'admin')
                                        <div class="user-actions">
                                            <button type="button" class="action-btn-small view-password" 
                                                    onclick="showPassword('{{ $user->id }}', '{{ $user->plain_password ?? '123456' }}')"
                                                    title="Ver Senha">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <form method="POST" action="{{ route('admin.toggle-status', $user->id) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="action-btn-small {{ $user->status === 'active' ? 'deactivate' : 'activate' }}" 
                                                        title="{{ $user->status === 'active' ? 'Desativar' : 'Ativar' }}">
                                                    <i class="fas {{ $user->status === 'active' ? 'fa-ban' : 'fa-check' }}"></i>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.delete-user', $user->id) }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn-small delete" 
                                                        onclick="return confirm('Tem certeza que deseja excluir este usuário?')"
                                                        title="Excluir">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
@media (max-width: 1200px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .mechanic-card {
        grid-template-columns: auto 1fr auto;
        gap: 1rem;
    }
    
    .mechanic-actions {
        flex-direction: column;
        gap: 0.5rem;
    }
}

@media (max-width: 992px) {
    .admin-header-modern {
        padding: 1.5rem;
    }
    
    .header-content {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .stat-card-modern {
        padding: 1.5rem;
    }
    
    .mechanic-card {
        grid-template-columns: 1fr;
        text-align: center;
        gap: 1rem;
    }
    
    .mechanic-actions {
        flex-direction: row;
        justify-content: center;
    }
    
    .table-container {
        overflow-x: auto;
    }
    
    .modern-table {
        min-width: 800px;
    }
}

@media (max-width: 768px) {
    .container-fluid {
        padding-left: 10px;
        padding-right: 10px;
    }
    
    .admin-header-modern {
        padding: 1rem;
    }
    
    .admin-info h1 {
        font-size: 1.8rem;
    }
    
    .admin-logo {
        width: 80px;
        height: 80px;
    }
    
    .stat-card-modern {
        padding: 1rem;
    }
    
    .stat-content {
        gap: 1rem;
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        font-size: 1.5rem;
    }
    
    .stat-data h3 {
        font-size: 2rem;
    }
    
    .section-header h2 {
        font-size: 1.5rem;
    }
    
    .mechanic-card {
        padding: 1.5rem;
    }
    
    .action-btn {
        padding: 0.6rem 1rem;
        font-size: 0.85rem;
    }
    
    .modern-table th,
    .modern-table td {
        padding: 1rem 0.5rem;
        font-size: 0.9rem;
    }
    
    .user-cell {
        flex-direction: column;
        text-align: center;
        gap: 0.5rem;
    }
    
    .contact-info {
        text-align: center;
    }
    
    .user-actions {
        flex-direction: column;
        gap: 0.25rem;
    }
}

@media (max-width: 576px) {
    .admin-info h1 {
        font-size: 1.5rem;
    }
    
    .admin-logo {
        width: 60px;
        height: 60px;
    }
    
    .stat-card-modern {
        padding: 0.75rem;
    }
    
    .stat-content {
        flex-direction: column;
        text-align: center;
    }
    
    .stat-icon {
        width: 45px;
        height: 45px;
        font-size: 1.3rem;
    }
    
    .stat-data h3 {
        font-size: 1.8rem;
    }
    
    .section-header h2 {
        font-size: 1.3rem;
    }
    
    .mechanic-card {
        padding: 1rem;
    }
    
    .mechanic-avatar {
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
    }
    
    .action-btn {
        padding: 0.5rem 0.75rem;
        font-size: 0.8rem;
    }
    
    .modern-table {
        min-width: 600px;
    }
    
    .modern-table th,
    .modern-table td {
        padding: 0.75rem 0.25rem;
        font-size: 0.8rem;
    }
    
    .role-badge,
    .status-badge {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
    
    .action-btn-small {
        width: 28px;
        height: 28px;
        font-size: 0.7rem;
    }
}

@media (max-width: 480px) {
    .admin-info h1 {
        font-size: 1.3rem;
    }
    
    .stat-data h3 {
        font-size: 1.5rem;
    }
    
    .stat-data p {
        font-size: 0.9rem;
    }
    
    .section-header h2 {
        font-size: 1.2rem;
    }
    
    .mechanic-info h4 {
        font-size: 1rem;
    }
    
    .modern-table {
        min-width: 500px;
    }
}

.admin-logo {
    width: 100px;
    height: 100px;
    object-fit: contain;
    filter: drop-shadow(0 4px 8px rgba(255, 215, 0, 0.4));
    border-radius: 8px;
}

.view-password {
    background: linear-gradient(45deg, #17a2b8, #138496);
    color: white;
}

.view-password:hover {
    background: linear-gradient(45deg, #138496, #117a8b);
}

.password-modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    opacity: 0;
    transition: all 0.3s ease;
}

.password-modal.show {
    opacity: 1;
}

.password-modal-content {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    max-width: 400px;
    width: 90%;
    text-align: center;
    transform: scale(0.9);
    transition: all 0.3s ease;
}

.password-modal.show .password-modal-content {
    transform: scale(1);
}

.password-modal h3 {
    color: #333;
    margin-bottom: 1rem;
}

.password-display {
    background: #f8f9fa;
    border: 2px solid #dee2e6;
    border-radius: 8px;
    padding: 1rem;
    margin: 1rem 0;
    font-family: monospace;
    font-size: 1.2rem;
    font-weight: bold;
    color: #495057;
    word-break: break-all;
}

.password-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 1.5rem;
}

.btn-copy {
    background: #28a745;
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-copy:hover {
    background: #218838;
}

.btn-close {
    background: #6c757d;
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-close:hover {
    background: #5a6268;
}
</style>

<script>
function showPassword(userId, password) {
    const modal = document.createElement('div');
    modal.className = 'password-modal';
    modal.innerHTML = `
        <div class="password-modal-content">
            <h3><i class="fas fa-key"></i> Senha do Usuário</h3>
            <p>ID: ${userId}</p>
            <div class="password-display" id="passwordDisplay">${password}</div>
            <div class="password-actions">
                <button class="btn-copy" onclick="copyPassword('${password}')">
                    <i class="fas fa-copy"></i> Copiar
                </button>
                <button class="btn-close" onclick="closePasswordModal()">
                    <i class="fas fa-times"></i> Fechar
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    setTimeout(() => modal.classList.add('show'), 10);
}

function closePasswordModal() {
    const modal = document.querySelector('.password-modal');
    if (modal) {
        modal.classList.remove('show');
        setTimeout(() => modal.remove(), 300);
    }
}

function copyPassword(password) {
    navigator.clipboard.writeText(password).then(() => {
        const btn = document.querySelector('.btn-copy');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i> Copiado!';
        btn.style.background = '#28a745';
        
        setTimeout(() => {
            btn.innerHTML = originalText;
            btn.style.background = '';
        }, 2000);
    }).catch(() => {
        alert('Erro ao copiar senha');
    });
}
</script>
@endsection