<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MEchanic')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/responsive.css') }}" rel="stylesheet">
    <style>
        :root {
            --primary-black: #000000;
            --primary-gold: #FFD700;
            --text-white: #FFFFFF;
            --dark-gold: #B8860B;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body { 
            background-color: var(--primary-black);
            color: var(--text-white);
            font-family: 'Arial', sans-serif;
            width: 100%;
            overflow-x: hidden;
        }
        
        .container, .container-fluid {
            width: 100%;
            padding-left: 15px;
            padding-right: 15px;
            margin-left: auto;
            margin-right: auto;
        }
        
        @media (min-width: 576px) {
            .container {
                max-width: 540px;
            }
        }
        
        @media (min-width: 768px) {
            .container {
                max-width: 720px;
            }
        }
        
        @media (min-width: 992px) {
            .container {
                max-width: 960px;
            }
        }
        
        @media (min-width: 1200px) {
            .container {
                max-width: 1140px;
            }
        }
        
        @media (min-width: 1400px) {
            .container {
                max-width: 1320px;
            }
        }
        
        /* Home Page Styles */
        .home-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        
        .hero-section {
            text-align: center;
            max-width: 800px;
        }
        
        .logo-container {
            margin-bottom: 3rem;
        }
        
        .main-logo {
            max-width: 250px;
            height: auto;
            margin-bottom: 1rem;
            filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.5));
        }
        
        .logo-subtitle {
            font-size: 1.2rem;
            color: var(--text-white);
            opacity: 0.8;
        }
        
        .description h2 {
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
            font-size: 2rem;
        }
        
        .description p {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin: 2rem 0;
        }
        
        .feature {
            padding: 1.5rem;
            border: 1px solid var(--primary-gold);
            border-radius: 8px;
            background: rgba(255, 215, 0, 0.1);
        }
        
        .feature h3 {
            color: var(--primary-gold);
            margin-bottom: 1rem;
        }
        
        .action-buttons {
            margin-top: 3rem;
        }
        
        .btn-primary {
            background-color: var(--primary-gold);
            border-color: var(--primary-gold);
            color: var(--primary-black);
            font-weight: bold;
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: var(--dark-gold);
            border-color: var(--dark-gold);
            color: var(--primary-black);
            transform: translateY(-2px);
        }
        
        .login-link {
            margin-top: 1.5rem;
            color: var(--text-white);
        }
        
        .login-link a {
            color: var(--primary-gold);
            text-decoration: none;
            font-weight: bold;
            margin-left: 0.5rem;
        }
        
        .login-link a:hover {
            color: var(--dark-gold);
            text-decoration: underline;
        }
        
        /* Selection Page Styles */
        .selection-container {
            max-width: 800px;
            margin: 5rem auto;
            text-align: center;
        }
        
        .selection-container h1 {
            color: var(--primary-gold);
        }
        
        .selection-container .lead {
            color: var(--text-white);
            opacity: 0.9;
        }
        
        .card {
            background-color: rgba(255, 215, 0, 0.1);
            border: 1px solid var(--primary-gold);
            color: var(--text-white);
        }
        
        .card-title {
            color: var(--primary-gold);
        }
        
        .btn-outline-primary {
            border-color: var(--primary-gold);
            color: var(--primary-gold);
        }
        
        .btn-outline-primary:hover {
            background-color: var(--primary-gold);
            border-color: var(--primary-gold);
            color: var(--primary-black);
        }
        
        /* Form Styles */
        .card-container {
            max-width: 500px;
            margin: 5rem auto;
        }
        
        .form-control {
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid var(--primary-gold);
            color: var(--text-white);
        }
        
        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: var(--primary-gold);
            color: var(--text-white);
            box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
        }
        
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }
        
        .form-label {
            color: var(--text-white);
        }
        
        .invalid-feedback {
            color: #ff6b6b;
        }
        
        .form-control.is-invalid {
            border-color: #ff6b6b;
        }
        
        .alert-success {
            background-color: rgba(40, 167, 69, 0.2);
            border-color: #28a745;
            color: #d4edda;
        }
        
        .alert-danger {
            background-color: rgba(220, 53, 69, 0.2);
            border-color: #dc3545;
            color: #f8d7da;
        }
        
        .form-check-input:checked {
            background-color: var(--primary-gold);
            border-color: var(--primary-gold);
        }
        
        .form-check-label {
            color: var(--text-white);
        }
        
        hr {
            border-color: var(--primary-gold);
            opacity: 0.3;
        }
        
        /* Client Dashboard Styles */
        .client-header {
            background-color: rgba(255, 215, 0, 0.1);
            border-bottom: 1px solid var(--primary-gold);
        }
        
        .header-logo {
            max-width: 80px;
            height: auto;
        }
        
        .cart-icon {
            color: var(--primary-gold);
            font-size: 1.5rem;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .cart-icon:hover {
            color: var(--dark-gold);
        }
        
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .profile-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid var(--primary-gold);
            background-color: var(--primary-gold);
            color: var(--primary-black);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .profile-icon:hover {
            background-color: var(--dark-gold);
            border-color: var(--dark-gold);
        }
        
        .profile-icon img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .dropdown-menu {
            background-color: var(--primary-black);
            border: 1px solid var(--primary-gold);
        }
        
        .dropdown-item {
            color: var(--text-white);
        }
        
        .dropdown-item:hover {
            background-color: rgba(255, 215, 0, 0.1);
            color: var(--primary-gold);
        }
        
        .dropdown-divider {
            border-color: var(--primary-gold);
            opacity: 0.3;
        }
        
        /* Parts Cards */
        .part-card {
            border: 1px solid var(--primary-gold);
            border-radius: 8px;
            padding: 1rem;
            background-color: rgba(255, 215, 0, 0.05);
            transition: transform 0.3s ease;
        }
        
        .part-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(255, 215, 0, 0.2);
        }
        
        .part-image {
            width: 100%;
            height: 100px;
            object-fit: cover;
            border-radius: 4px;
            margin-bottom: 0.5rem;
        }
        
        .part-info h6 {
            color: var(--primary-gold);
            margin-bottom: 0.25rem;
        }
        
        .part-brand {
            color: var(--text-white);
            opacity: 0.8;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }
        
        .part-price {
            color: var(--primary-gold);
            font-weight: bold;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }
        
        .spinner-border.text-warning {
            color: var(--primary-gold) !important;
        }
        
        /* Profile Page Styles */
        .profile-header {
            display: flex;
            align-items: center;
            gap: 2rem;
            padding: 2rem;
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
            border-radius: 15px;
            border: 1px solid var(--primary-gold);
        }
        
        .profile-avatar {
            position: relative;
        }
        
        .profile-avatar img, .avatar-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary-gold);
        }
        
        .avatar-placeholder {
            background-color: rgba(255, 215, 0, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: var(--primary-gold);
        }
        
        .change-photo-btn {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: var(--primary-gold);
            color: var(--primary-black);
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .change-photo-btn:hover {
            background-color: var(--dark-gold);
            transform: scale(1.1);
        }
        
        .profile-info h2 {
            color: var(--primary-gold);
            margin-bottom: 0.5rem;
        }
        
        .profile-info p {
            color: var(--text-white);
            opacity: 0.8;
            margin-bottom: 0.5rem;
        }
        
        .profile-badge {
            background-color: var(--primary-gold);
            color: var(--primary-black);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: bold;
        }
        
        .profile-card {
            border: 1px solid var(--primary-gold);
            background-color: rgba(255, 215, 0, 0.05);
        }
        
        .profile-card .card-title {
            color: var(--primary-gold);
            border-bottom: 1px solid rgba(255, 215, 0, 0.3);
            padding-bottom: 0.75rem;
            margin-bottom: 1.5rem;
        }
        
        .danger-card {
            border: 1px solid #dc3545;
            background-color: rgba(220, 53, 69, 0.05);
        }
        
        .upload-area {
            border: 2px dashed var(--primary-gold);
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .upload-area:hover {
            background-color: rgba(255, 215, 0, 0.1);
        }
        
        .upload-area input[type="file"] {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }
        
        .upload-area i {
            font-size: 3rem;
            color: var(--primary-gold);
            margin-bottom: 1rem;
        }
        
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 10px;
        }
        
        /* Cart Page Styles */
        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--primary-gold);
        }
        
        .cart-header h2 {
            color: var(--primary-gold);
            margin: 0;
        }
        
        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
            border-radius: 15px;
            border: 1px solid var(--primary-gold);
        }
        
        .empty-cart-icon {
            font-size: 5rem;
            color: var(--primary-gold);
            margin-bottom: 1rem;
            opacity: 0.7;
        }
        
        .empty-cart h3 {
            color: var(--primary-gold);
            margin-bottom: 1rem;
        }
        
        .empty-cart p {
            color: var(--text-white);
            opacity: 0.8;
            margin-bottom: 2rem;
        }
        
        .cart-items {
            background-color: rgba(255, 215, 0, 0.05);
            border-radius: 10px;
            padding: 1rem;
        }
        
        .cart-item {
            display: flex;
            align-items: center;
            padding: 1.5rem;
            margin-bottom: 1rem;
            background-color: rgba(255, 215, 0, 0.1);
            border-radius: 10px;
            border: 1px solid rgba(255, 215, 0, 0.3);
            transition: all 0.3s ease;
        }
        
        .cart-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 215, 0, 0.2);
        }
        
        .item-image img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 1rem;
        }
        
        .item-details {
            flex: 1;
            margin-right: 1rem;
        }
        
        .item-details h5 {
            color: var(--primary-gold);
            margin-bottom: 0.25rem;
        }
        
        .item-brand {
            color: var(--text-white);
            opacity: 0.7;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }
        
        .item-price {
            color: var(--text-white);
            font-weight: bold;
        }
        
        .item-quantity {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-right: 1rem;
        }
        
        .qty-btn {
            width: 35px;
            height: 35px;
            border: 1px solid var(--primary-gold);
            background-color: transparent;
            color: var(--primary-gold);
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .qty-btn:hover {
            background-color: var(--primary-gold);
            color: var(--primary-black);
        }
        
        .qty-display {
            min-width: 40px;
            text-align: center;
            font-weight: bold;
            color: var(--text-white);
        }
        
        .item-total {
            text-align: right;
        }
        
        .total-price {
            color: var(--primary-gold);
            font-weight: bold;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }
        
        .remove-btn {
            background: none;
            border: none;
            color: #dc3545;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        
        .remove-btn:hover {
            background-color: rgba(220, 53, 69, 0.1);
        }
        
        .cart-summary {
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
            border: 1px solid var(--primary-gold);
            border-radius: 15px;
            padding: 2rem;
            position: sticky;
            top: 2rem;
        }
        
        .cart-summary h4 {
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
            border-bottom: 1px solid rgba(255, 215, 0, 0.3);
            padding-bottom: 0.75rem;
        }
        
        .summary-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            color: var(--text-white);
        }
        
        .summary-total {
            display: flex;
            justify-content: space-between;
            font-size: 1.25rem;
            font-weight: bold;
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
        }
        
        .cart-actions .btn {
            margin-bottom: 0.5rem;
        }
        
        /* Vehicle Card Styles */
        .vehicle-card {
            border: 1px solid var(--primary-gold);
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
        }
        
        .vehicle-image {
            position: relative;
        }
        
        .car-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid var(--primary-gold);
        }
        
        .car-placeholder {
            width: 100%;
            height: 200px;
            background-color: rgba(255, 215, 0, 0.1);
            border: 2px dashed var(--primary-gold);
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--primary-gold);
        }
        
        .car-placeholder i {
            font-size: 3rem;
            margin-bottom: 0.5rem;
        }
        
        .vehicle-info {
            padding-left: 1rem;
        }
        
        .info-item {
            display: flex;
            margin-bottom: 0.75rem;
        }
        
        .info-item label {
            font-weight: bold;
            color: var(--primary-gold);
            min-width: 120px;
        }
        
        .info-item span {
            color: var(--text-white);
        }
        
        /* Modern Admin Dashboard */
        .admin-modern {
            background: linear-gradient(135deg, var(--primary-black) 0%, #1a1a1a 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        
        .admin-header-modern {
            background: linear-gradient(145deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
            border: 1px solid var(--primary-gold);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }
        
        .admin-header-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-gold), #ffd700, var(--primary-gold));
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-brand {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .admin-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--primary-black);
            box-shadow: 0 8px 16px rgba(255, 215, 0, 0.3);
        }
        
        .admin-info h1 {
            color: var(--primary-gold);
            font-size: 2.2rem;
            font-weight: 700;
            margin: 0 0 0.5rem 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .admin-info p {
            color: var(--text-white);
            opacity: 0.9;
            margin: 0;
            font-size: 1.1rem;
        }
        
        .menu-btn {
            width: 50px;
            height: 50px;
            background: rgba(255, 215, 0, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 50%;
            color: var(--primary-gold);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .menu-btn:hover {
            background: var(--primary-gold);
            color: var(--primary-black);
            transform: scale(1.1);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        
        .stat-card-modern {
            background: linear-gradient(145deg, rgba(255, 215, 0, 0.08), rgba(255, 215, 0, 0.03));
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 20px;
            padding: 2rem;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .stat-card-modern:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(255, 215, 0, 0.2);
            border-color: var(--primary-gold);
        }
        
        .stat-background {
            position: absolute;
            top: -50%;
            right: -20%;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            opacity: 0.1;
        }
        
        .stat-card-modern.users .stat-background {
            background: linear-gradient(45deg, #007bff, #0056b3);
        }
        
        .stat-card-modern.mechanics .stat-background {
            background: linear-gradient(45deg, var(--primary-gold), #ffd700);
        }
        
        .stat-card-modern.pending .stat-background {
            background: linear-gradient(45deg, #ffc107, #e0a800);
        }
        
        .stat-card-modern.clients .stat-background {
            background: linear-gradient(45deg, #28a745, #1e7e34);
        }
        
        .stat-content {
            display: flex;
            align-items: flex-start;
            gap: 1.5rem;
            position: relative;
            z-index: 2;
        }
        
        .stat-card-modern .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
            flex-shrink: 0;
        }
        
        .stat-card-modern.users .stat-icon {
            background: linear-gradient(145deg, #007bff, #0056b3);
        }
        
        .stat-card-modern.mechanics .stat-icon {
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            color: var(--primary-black);
        }
        
        .stat-card-modern.pending .stat-icon {
            background: linear-gradient(145deg, #ffc107, #e0a800);
            color: var(--primary-black);
        }
        
        .stat-card-modern.clients .stat-icon {
            background: linear-gradient(145deg, #28a745, #1e7e34);
        }
        
        .stat-data h3 {
            color: var(--primary-gold);
            font-size: 2.5rem;
            font-weight: 800;
            margin: 0 0 0.5rem 0;
            line-height: 1;
        }
        
        .stat-data p {
            color: var(--text-white);
            font-size: 1.1rem;
            font-weight: 600;
            margin: 0 0 1rem 0;
        }
        
        .stat-trend {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: var(--text-white);
            opacity: 0.7;
        }
        
        .stat-trend i {
            color: var(--primary-gold);
        }
        
        .section-modern {
            margin-bottom: 3rem;
        }
        
        .section-header {
            margin-bottom: 2rem;
        }
        
        .section-header h2 {
            color: var(--primary-gold);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .section-header p {
            color: var(--text-white);
            opacity: 0.8;
            margin: 0;
        }
        
        .pending-mechanics {
            display: grid;
            gap: 1.5rem;
        }
        
        .mechanic-card {
            background: linear-gradient(145deg, rgba(255, 215, 0, 0.08), rgba(255, 215, 0, 0.03));
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 15px;
            padding: 2rem;
            display: grid;
            grid-template-columns: auto 1fr auto auto;
            gap: 1.5rem;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        .mechanic-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 215, 0, 0.15);
            border-color: var(--primary-gold);
        }
        
        .mechanic-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--primary-black);
        }
        
        .mechanic-info h4 {
            color: var(--primary-gold);
            margin: 0 0 0.5rem 0;
            font-weight: 600;
        }
        
        .mechanic-info p {
            margin: 0.25rem 0;
            font-size: 0.9rem;
        }
        
        .mechanic-info .email {
            color: var(--text-white);
            opacity: 0.9;
        }
        
        .mechanic-info .phone {
            color: var(--text-white);
            opacity: 0.8;
        }
        
        .mechanic-info .date {
            color: var(--text-white);
            opacity: 0.6;
        }
        
        .curriculum-btn {
            background: rgba(0, 123, 255, 0.1);
            border: 1px solid rgba(0, 123, 255, 0.3);
            color: #007bff;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .curriculum-btn:hover {
            background: rgba(0, 123, 255, 0.2);
            color: #0056b3;
        }
        
        .no-curriculum {
            color: var(--text-white);
            opacity: 0.5;
            font-style: italic;
        }
        
        .mechanic-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .action-btn {
            padding: 0.75rem 1rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }
        
        .action-btn.approve {
            background: linear-gradient(145deg, #28a745, #1e7e34);
            color: white;
        }
        
        .action-btn.approve:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        
        .action-btn.reject {
            background: linear-gradient(145deg, #dc3545, #c82333);
            color: white;
        }
        
        .action-btn.reject:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        }
        
        .users-table-modern {
            background: linear-gradient(145deg, rgba(255, 215, 0, 0.05), rgba(255, 215, 0, 0.02));
            border: 1px solid rgba(255, 215, 0, 0.2);
            border-radius: 15px;
            overflow: hidden;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        .modern-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .modern-table thead {
            background: rgba(255, 215, 0, 0.1);
        }
        
        .modern-table th {
            padding: 1.5rem 1rem;
            text-align: left;
            color: var(--primary-gold);
            font-weight: 600;
            border-bottom: 1px solid rgba(255, 215, 0, 0.2);
        }
        
        .modern-table td {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid rgba(255, 215, 0, 0.1);
        }
        
        .modern-table tbody tr:hover {
            background: rgba(255, 215, 0, 0.05);
        }
        
        .user-cell {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-avatar-small {
            width: 40px;
            height: 40px;
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-black);
            font-size: 1rem;
        }
        
        .user-details strong {
            color: var(--text-white);
            display: block;
            margin-bottom: 0.25rem;
        }
        
        .user-details small {
            color: var(--text-white);
            opacity: 0.6;
        }
        
        .contact-info .email {
            color: var(--text-white);
            margin-bottom: 0.25rem;
        }
        
        .contact-info .phone {
            color: var(--text-white);
            opacity: 0.7;
            font-size: 0.9rem;
        }
        
        .role-badge, .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .role-badge.admin {
            background: linear-gradient(145deg, #dc3545, #c82333);
            color: white;
        }
        
        .role-badge.mechanic {
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            color: var(--primary-black);
        }
        
        .role-badge.client {
            background: linear-gradient(145deg, #007bff, #0056b3);
            color: white;
        }
        
        .status-badge.active {
            background: linear-gradient(145deg, #28a745, #1e7e34);
            color: white;
        }
        
        .status-badge.pending {
            background: linear-gradient(145deg, #ffc107, #e0a800);
            color: var(--primary-black);
        }
        
        .status-badge.rejected {
            background: linear-gradient(145deg, #dc3545, #c82333);
            color: white;
        }
        
        .date-info strong {
            color: var(--text-white);
            display: block;
        }
        
        .date-info small {
            color: var(--text-white);
            opacity: 0.6;
        }
        
        .user-actions {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
        }
        
        .action-btn-small {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
        }
        
        .action-btn-small.activate {
            background: linear-gradient(145deg, #28a745, #1e7e34);
            color: white;
        }
        
        .action-btn-small.deactivate {
            background: linear-gradient(145deg, #ffc107, #e0a800);
            color: var(--primary-black);
        }
        
        .action-btn-small.delete {
            background: linear-gradient(145deg, #dc3545, #c82333);
            color: white;
        }
        
        .action-btn-small:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        
        .alert-modern {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            animation: slideIn 0.3s ease;
        }
        
        .alert-modern.success {
            background: rgba(40, 167, 69, 0.1);
            border: 1px solid rgba(40, 167, 69, 0.3);
            color: #28a745;
        }
        
        .alert-modern.error {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #dc3545;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Client Dashboard Modern */
        .client-modern {
            background: linear-gradient(135deg, var(--primary-black) 0%, #1a1a1a 100%);
            min-height: 100vh;
        }
        
        .client-header-modern {
            background: linear-gradient(145deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
            border-bottom: 2px solid rgba(255, 215, 0, 0.3);
            padding: 1.5rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(15px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }
        
        .client-header-modern .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 100%;
            margin: 0 auto;
        }
        
        .client-brand {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex: 1;
        }
        
        .brand-logo {
            flex-shrink: 0;
        }
        
        .brand-logo img {
            width: 100px;
            height: 100px;
            object-fit: contain;
            filter: drop-shadow(0 4px 8px rgba(255, 215, 0, 0.4));
            border-radius: 8px;
        }
        
        .welcome-message {
            flex: 1;
            min-width: 0;
        }
        
        .welcome-message h1 {
            color: var(--primary-gold);
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0 0 0.25rem 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .welcome-message p {
            color: var(--text-white);
            opacity: 0.8;
            margin: 0;
            font-size: 0.95rem;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-shrink: 0;
        }
        
        .cart-modern {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            color: var(--text-white);
            transition: all 0.3s ease;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            background: rgba(255, 215, 0, 0.05);
            border: 1px solid rgba(255, 215, 0, 0.2);
            min-width: 80px;
        }
        
        .cart-modern:hover {
            color: var(--primary-gold);
            background: rgba(255, 215, 0, 0.15);
            border-color: var(--primary-gold);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 215, 0, 0.2);
        }
        
        .cart-icon {
            position: relative;
            font-size: 1.5rem;
        }
        
        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: linear-gradient(45deg, #dc3545, #c82333);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: bold;
        }
        
        .cart-modern span {
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .profile-modern {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: rgba(255, 215, 0, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 50px;
            padding: 0.5rem 1rem;
            color: var(--text-white);
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 120px;
            justify-content: center;
        }
        
        .profile-modern:hover {
            background: rgba(255, 215, 0, 0.2);
            border-color: var(--primary-gold);
            color: var(--primary-gold);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 215, 0, 0.2);
        }
        
        .profile-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-black);
            overflow: hidden;
        }
        
        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .modern-dropdown {
            background: var(--primary-black);
            border: 1px solid var(--primary-gold);
            border-radius: 12px;
            padding: 0.5rem 0;
        }
        
        .modern-dropdown .dropdown-item {
            color: var(--text-white);
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
        }
        
        .modern-dropdown .dropdown-item:hover {
            background: rgba(255, 215, 0, 0.1);
            color: var(--primary-gold);
        }
        
        .vehicle-section-modern,
        .parts-section-modern {
            margin: 2rem 0;
        }
        
        .section-header {
            margin-bottom: 2rem;
        }
        
        .section-header h2 {
            color: var(--primary-gold);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .section-header p {
            color: var(--text-white);
            opacity: 0.8;
            margin: 0;
        }
        
        .vehicle-card-modern {
            background: linear-gradient(145deg, rgba(255, 215, 0, 0.08), rgba(255, 215, 0, 0.03));
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 20px;
            padding: 2.5rem;
            display: grid;
            grid-template-columns: 1fr 2fr auto;
            gap: 2rem;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        .vehicle-card-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-gold), #ffd700, var(--primary-gold));
        }
        
        .car-image-container {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            background: rgba(255, 215, 0, 0.05);
            aspect-ratio: 4/3;
        }
        
        .car-image-modern {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 15px;
        }
        
        .car-placeholder-modern {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: var(--text-white);
            text-align: center;
        }
        
        .loading-animation {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .loading-animation i {
            font-size: 3rem;
            color: var(--primary-gold);
            animation: pulse 2s infinite;
        }
        
        .loading-dots {
            display: flex;
            gap: 0.5rem;
        }
        
        .loading-dots span {
            width: 8px;
            height: 8px;
            background: var(--primary-gold);
            border-radius: 50%;
            animation: bounce 1.4s infinite ease-in-out;
        }
        
        .loading-dots span:nth-child(1) { animation-delay: -0.32s; }
        .loading-dots span:nth-child(2) { animation-delay: -0.16s; }
        
        @keyframes bounce {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1); }
        }
        
        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }
        
        .detail-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: rgba(255, 215, 0, 0.05);
            border-radius: 12px;
            border: 1px solid rgba(255, 215, 0, 0.2);
            transition: all 0.3s ease;
        }
        
        .detail-item:hover {
            background: rgba(255, 215, 0, 0.1);
            transform: translateY(-2px);
        }
        
        .detail-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-black);
            font-size: 1.2rem;
        }
        
        .detail-content label {
            display: block;
            color: var(--text-white);
            opacity: 0.7;
            font-size: 0.85rem;
            margin-bottom: 0.25rem;
        }
        
        .detail-content span {
            color: var(--text-white);
            font-weight: 600;
            font-size: 1rem;
        }
        
        .vehicle-actions {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .action-btn {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            white-space: nowrap;
        }
        
        .action-btn.primary {
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            color: var(--primary-black);
        }
        
        .action-btn.primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 215, 0, 0.4);
            color: var(--primary-black);
        }
        
        .action-btn.secondary {
            background: transparent;
            color: var(--primary-gold);
            border-color: var(--primary-gold);
        }
        
        .action-btn.secondary:hover {
            background: var(--primary-gold);
            color: var(--primary-black);
            transform: translateY(-3px);
        }
        
        .parts-container-modern {
            background: linear-gradient(145deg, rgba(255, 215, 0, 0.05), rgba(255, 215, 0, 0.02));
            border: 1px solid rgba(255, 215, 0, 0.2);
            border-radius: 20px;
            padding: 2rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
        }
        
        .empty-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(145deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            font-size: 2.5rem;
            color: var(--primary-gold);
        }
        
        .empty-state h3 {
            color: var(--primary-gold);
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .empty-state p {
            color: var(--text-white);
            opacity: 0.8;
            margin-bottom: 2rem;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .btn-search-parts {
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            color: var(--primary-black);
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-search-parts:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 215, 0, 0.4);
        }
        
        .loading-state {
            text-align: center;
            padding: 3rem 2rem;
        }
        
        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255, 215, 0, 0.2);
            border-top: 4px solid var(--primary-gold);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 2rem;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .loading-state h3 {
            color: var(--primary-gold);
            margin-bottom: 1rem;
        }
        
        .loading-state p {
            color: var(--text-white);
            opacity: 0.8;
        }
        
        .parts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }
        
        .part-card-modern {
            background: linear-gradient(145deg, rgba(255, 215, 0, 0.08), rgba(255, 215, 0, 0.03));
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .part-card-modern:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(255, 215, 0, 0.2);
            border-color: var(--primary-gold);
        }
        
        .part-image-container {
            position: relative;
            height: 150px;
            overflow: hidden;
        }
        
        .part-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.3s ease;
        }
        
        .part-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: all 0.3s ease;
        }
        
        .part-overlay i {
            color: var(--primary-gold);
            font-size: 2rem;
        }
        
        .part-card-modern:hover .part-overlay {
            opacity: 1;
        }
        
        .part-details {
            padding: 1.5rem;
        }
        
        .part-details h4 {
            color: var(--primary-gold);
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .part-brand {
            color: var(--text-white);
            opacity: 0.7;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .part-price {
            color: var(--primary-gold);
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .add-to-cart-btn {
            width: 100%;
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            color: var(--primary-black);
            border: none;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .add-to-cart-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
        }
        
        .modern-modal .modal-content {
            background: var(--primary-black);
            border: 1px solid var(--primary-gold);
            border-radius: 15px;
        }
        
        .modern-modal .modal-header {
            border-bottom: 1px solid rgba(255, 215, 0, 0.2);
        }
        
        .modern-modal .modal-title {
            color: var(--primary-gold);
        }
        
        .upload-area-modern {
            border: 2px dashed rgba(255, 215, 0, 0.5);
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            background: rgba(255, 215, 0, 0.02);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }
        
        .upload-area-modern:hover {
            border-color: var(--primary-gold);
            background: rgba(255, 215, 0, 0.05);
        }
        
        .upload-area-modern input[type="file"] {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }
        
        .upload-content i {
            font-size: 3rem;
            color: var(--primary-gold);
            margin-bottom: 1rem;
        }
        
        .upload-content h6 {
            color: var(--text-white);
            margin-bottom: 0.5rem;
        }
        
        .upload-content p {
            color: var(--text-white);
            opacity: 0.7;
            margin: 0;
        }
        
        .preview-area img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 8px;
        }
        
        /* Chat System Styles */
        .chat-section-modern {
            margin: 2rem 0;
        }
        
        .chat-container-modern {
            background: linear-gradient(145deg, rgba(255, 215, 0, 0.05), rgba(255, 215, 0, 0.02));
            border: 1px solid rgba(255, 215, 0, 0.2);
            border-radius: 20px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 2fr;
            min-height: 500px;
        }
        
        .mechanics-list {
            background: rgba(255, 215, 0, 0.03);
            border-right: 1px solid rgba(255, 215, 0, 0.2);
            padding: 1.5rem;
        }
        
        .mechanics-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 215, 0, 0.2);
        }
        
        .mechanics-header h4 {
            color: var(--primary-gold);
            margin: 0;
            font-weight: 600;
        }
        
        .online-count {
            background: linear-gradient(145deg, #28a745, #1e7e34);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .mechanics-grid {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .loading-mechanics {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            color: var(--text-white);
            opacity: 0.7;
        }
        
        .mechanic-card-chat {
            background: rgba(255, 215, 0, 0.05);
            border: 1px solid rgba(255, 215, 0, 0.2);
            border-radius: 12px;
            padding: 1rem;
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: 1rem;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .mechanic-card-chat:hover {
            background: rgba(255, 215, 0, 0.1);
            border-color: var(--primary-gold);
            transform: translateY(-2px);
        }
        
        .mechanic-avatar-chat {
            width: 50px;
            height: 50px;
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-black);
            position: relative;
        }
        
        .online-indicator {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 12px;
            height: 12px;
            background: #28a745;
            border: 2px solid white;
            border-radius: 50%;
        }
        
        .mechanic-info-chat h5 {
            color: var(--text-white);
            margin: 0 0 0.25rem 0;
            font-weight: 600;
        }
        
        .mechanic-info-chat p {
            color: var(--text-white);
            opacity: 0.7;
            margin: 0 0 0.5rem 0;
            font-size: 0.9rem;
        }
        
        .rating {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .rating i {
            color: #ffc107;
            font-size: 0.8rem;
        }
        
        .rating span {
            color: var(--text-white);
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .chat-btn {
            width: 40px;
            height: 40px;
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-black);
            font-size: 1.1rem;
        }
        
        .chat-area {
            display: flex;
            flex-direction: column;
        }
        
        .chat-header {
            background: rgba(255, 215, 0, 0.1);
            padding: 1rem 1.5rem;
            border-bottom: 1px solid rgba(255, 215, 0, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .chat-header .mechanic-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .chat-header .mechanic-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-black);
        }
        
        .chat-header .mechanic-details h5 {
            color: var(--text-white);
            margin: 0 0 0.25rem 0;
            font-weight: 600;
        }
        
        .chat-header .mechanic-details span {
            color: var(--text-white);
            opacity: 0.7;
            font-size: 0.9rem;
        }
        
        .close-chat {
            width: 40px;
            height: 40px;
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.3);
            border-radius: 50%;
            color: #dc3545;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .close-chat:hover {
            background: #dc3545;
            color: white;
        }
        
        .chat-messages {
            flex: 1;
            padding: 1.5rem;
            overflow-y: auto;
            max-height: 300px;
        }
        
        .message {
            margin-bottom: 1rem;
            display: flex;
        }
        
        .message.sent {
            justify-content: flex-end;
        }
        
        .message.received {
            justify-content: flex-start;
        }
        
        .message-content {
            max-width: 70%;
            padding: 1rem;
            border-radius: 15px;
            position: relative;
        }
        
        .message.sent .message-content {
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            color: var(--primary-black);
        }
        
        .message.received .message-content {
            background: rgba(255, 215, 0, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.2);
            color: var(--text-white);
        }
        
        .message-content p {
            margin: 0 0 0.5rem 0;
            line-height: 1.4;
        }
        
        .message-time {
            font-size: 0.75rem;
            opacity: 0.7;
        }
        
        .chat-input-area {
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255, 215, 0, 0.2);
        }
        
        .chat-input-area .input-group {
            display: flex;
            gap: 0.5rem;
        }
        
        .chat-input-area input {
            flex: 1;
            padding: 1rem;
            background: rgba(255, 215, 0, 0.05);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 25px;
            color: var(--text-white);
            outline: none;
        }
        
        .chat-input-area input:focus {
            border-color: var(--primary-gold);
            background: rgba(255, 215, 0, 0.1);
        }
        
        .chat-input-area input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
        
        .chat-input-area button {
            width: 50px;
            height: 50px;
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            border: none;
            border-radius: 50%;
            color: var(--primary-black);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .chat-input-area button:hover {
            transform: scale(1.1);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
        }
        
        .no-mechanics {
            color: var(--text-white);
            opacity: 0.7;
            text-align: center;
            padding: 2rem;
            font-style: italic;
        }
        
        /* Profile Modern Styles */
        .profile-modern {
            background: var(--primary-black);
            min-height: 100vh;
            padding: 2rem 0;
        }
        
        .profile-nav {
            margin-bottom: 2rem;
        }
        
        .back-btn-modern {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            background: rgba(255, 215, 0, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
            color: var(--primary-gold);
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .back-btn-modern:hover {
            background: var(--primary-gold);
            color: var(--primary-black);
            transform: translateX(-5px);
        }
        
        .profile-header-modern {
            background: rgba(0, 0, 0, 0.8);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 20px;
            padding: 3rem 2rem 2rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .profile-header-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-gold), #ffd700, var(--primary-gold));
        }
        
        .profile-background {
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255, 215, 0, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .profile-content {
            display: flex;
            align-items: center;
            gap: 2rem;
            position: relative;
            z-index: 2;
        }
        
        .profile-avatar-modern {
            position: relative;
        }
        
        .avatar-container {
            position: relative;
            width: 120px;
            height: 120px;
        }
        
        .avatar-container img,
        .avatar-placeholder-modern {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--primary-gold);
            box-shadow: 0 8px 16px rgba(255, 215, 0, 0.3);
        }
        
        .avatar-placeholder-modern {
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: var(--primary-black);
        }
        
        .change-photo-modern {
            position: absolute;
            bottom: 5px;
            right: 5px;
            width: 40px;
            height: 40px;
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            border: 3px solid var(--primary-black);
            border-radius: 50%;
            color: var(--primary-black);
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .change-photo-modern:hover {
            transform: scale(1.1);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.4);
        }
        
        .profile-info-modern h1 {
            color: var(--primary-gold);
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0 0 0.5rem 0;
        }
        
        .profile-email {
            color: var(--text-white);
            opacity: 0.8;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }
        
        .profile-badges {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .role-badge,
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .role-badge.client {
            background: linear-gradient(145deg, #007bff, #0056b3);
            color: white;
        }
        
        .role-badge.mechanic {
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            color: var(--primary-black);
        }
        
        .role-badge.admin {
            background: linear-gradient(145deg, #dc3545, #c82333);
            color: white;
        }
        
        .status-badge.active {
            background: linear-gradient(145deg, #28a745, #1e7e34);
            color: white;
        }
        
        .profile-form-modern {
            background: rgba(0, 0, 0, 0.6);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 20px;
            padding: 2.5rem;
            margin-bottom: 2rem;
        }
        
        .form-header {
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .form-header h2 {
            color: var(--primary-gold);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .form-header p {
            color: var(--text-white);
            opacity: 0.8;
            margin: 0;
        }
        
        .form-section {
            margin-bottom: 2rem;
        }
        
        .form-section h6 {
            color: var(--primary-gold);
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid rgba(255, 215, 0, 0.2);
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            color: var(--text-white);
            font-weight: 500;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        .modern-form .input-wrapper {
            position: relative;
        }
        
        .modern-form .input-wrapper i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-gold);
            z-index: 2;
        }
        
        .modern-form input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            background: rgba(255, 215, 0, 0.05);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 12px;
            color: var(--text-white);
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .modern-form input:focus {
            outline: none;
            border-color: var(--primary-gold);
            background: rgba(255, 215, 0, 0.1);
            box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.1);
        }
        
        .modern-form input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
        
        .form-actions {
            text-align: center;
            margin-top: 2rem;
        }
        
        .btn-save-modern {
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            color: var(--primary-black);
            border: none;
            padding: 1rem 3rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .btn-save-modern:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(255, 215, 0, 0.4);
        }
        
        .danger-zone-modern {
            background: rgba(0, 0, 0, 0.6);
            border: 1px solid rgba(220, 53, 69, 0.3);
            border-radius: 20px;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .danger-zone-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #dc3545, #ff4757, #dc3545);
        }
        
        .danger-header {
            margin-bottom: 1.5rem;
        }
        
        .danger-header h3 {
            color: #dc3545;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .danger-header p {
            color: var(--text-white);
            opacity: 0.8;
            margin: 0;
        }
        
        .danger-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 2rem;
        }
        
        .danger-info h5 {
            color: var(--text-white);
            margin-bottom: 0.5rem;
        }
        
        .danger-info p {
            color: var(--text-white);
            opacity: 0.7;
            margin: 0;
        }
        
        .btn-danger-modern {
            background: linear-gradient(145deg, #dc3545, #c82333);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
        }
        
        .btn-danger-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(220, 53, 69, 0.3);
        }
        
        @media (max-width: 768px) {
            .profile-content {
                flex-direction: column;
                text-align: center;
                gap: 1.5rem;
            }
            
            .profile-info-modern h1 {
                font-size: 2rem;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .danger-content {
                flex-direction: column;
                text-align: center;
            }
            
            .chat-container-modern {
                grid-template-columns: 1fr;
                min-height: 400px;
            }
            
            .mechanics-list {
                border-right: none;
                border-bottom: 1px solid rgba(255, 215, 0, 0.2);
            }
            
            .chat-area {
                min-height: 300px;
            }
        }
        
        @media (max-width: 768px) {
            .client-header-modern {
                padding: 1rem 0;
            }
            
            .client-header-modern .header-content {
                flex-direction: column;
                gap: 1.5rem;
                text-align: center;
            }
            
            .client-brand {
                flex-direction: column;
                gap: 1rem;
                align-items: center;
                width: 100%;
            }
            
            .welcome-message {
                text-align: center;
            }
            
            .welcome-message h1 {
                font-size: 1.5rem;
                white-space: normal;
            }
            
            .header-actions {
                justify-content: center;
                gap: 2rem;
            }
            
            .vehicle-card-modern {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 1.5rem;
            }
            
            .details-grid {
                grid-template-columns: 1fr;
            }
            
            .vehicle-actions {
                flex-direction: row;
                justify-content: center;
            }
            
            .parts-grid {
                grid-template-columns: 1fr;
            }
            
            .brand-logo img {
                width: 70px;
                height: 70px;
            }
        }
        
        .admin-feature {
            border: 1px solid var(--primary-gold);
            background: rgba(255, 215, 0, 0.05);
            border-radius: 8px;
            padding: 1rem;
        }
        
        .admin-feature h3 {
            color: var(--primary-gold);
        }
        
        .admin-feature small {
            color: var(--text-white);
            opacity: 0.7;
            font-style: italic;
        }
        
        /* Modern Home Page Styles */
        .modern-home {
            background-color: var(--primary-black);
        }
        
        .hero-modern {
            position: relative;
            overflow: hidden;
            min-height: 100vh;
        }
        
        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 50%, rgba(255, 215, 0, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 70% 80%, rgba(255, 215, 0, 0.05) 0%, transparent 50%);
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .brand-section {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .hero-logo {
            width: 150px;
            height: auto;
            margin-bottom: 1rem;
            filter: drop-shadow(0 4px 12px rgba(255, 215, 0, 0.4));
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--primary-gold);
            margin: 0;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
            color: var(--text-white);
            opacity: 0.9;
            margin: 0.5rem 0 0 0;
        }
        
        .hero-description h2 {
            font-size: 2.2rem;
            color: var(--text-white);
            margin-bottom: 1rem;
            font-weight: 600;
        }
        
        .hero-description p {
            font-size: 1.1rem;
            color: var(--text-white);
            opacity: 0.8;
            line-height: 1.6;
            margin-bottom: 2rem;
        }
        
        .hero-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .btn-modern {
            padding: 1rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .btn-modern.primary {
            background: linear-gradient(45deg, var(--primary-gold), #ffd700);
            color: var(--primary-black);
        }
        
        .btn-modern.primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 215, 0, 0.4);
            color: var(--primary-black);
        }
        
        .btn-modern.secondary {
            background: transparent;
            color: var(--primary-gold);
            border-color: var(--primary-gold);
        }
        
        .btn-modern.secondary:hover {
            background: var(--primary-gold);
            color: var(--primary-black);
            transform: translateY(-3px);
        }
        
        .hero-visual {
            position: relative;
            height: 500px;
        }
        
        .floating-cards {
            position: relative;
            width: 100%;
            height: 100%;
        }
        
        .card-float {
            position: absolute;
            background: linear-gradient(145deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
            border: 1px solid var(--primary-gold);
            border-radius: 15px;
            padding: 1.5rem;
            backdrop-filter: blur(10px);
            animation: float 6s ease-in-out infinite;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            text-align: center;
        }
        
        .card-float i {
            font-size: 2rem;
            color: var(--primary-gold);
        }
        
        .card-float span {
            color: var(--text-white);
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .card-1 {
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .card-2 {
            top: 40%;
            right: 20%;
            animation-delay: 2s;
        }
        
        .card-3 {
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .features-modern {
            padding: 5rem 0;
            background: linear-gradient(180deg, var(--primary-black) 0%, rgba(255, 215, 0, 0.02) 50%, var(--primary-black) 100%);
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }
        
        .section-header h2 {
            font-size: 2.5rem;
            color: var(--primary-gold);
            margin-bottom: 1rem;
            font-weight: 700;
        }
        
        .section-header p {
            font-size: 1.1rem;
            color: var(--text-white);
            opacity: 0.8;
        }
        
        .feature-card-modern {
            background: linear-gradient(145deg, rgba(255, 215, 0, 0.08), rgba(255, 215, 0, 0.03));
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 20px;
            padding: 2rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .feature-card-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-gold), #ffd700);
        }
        
        .feature-card-modern:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(255, 215, 0, 0.2);
            border-color: var(--primary-gold);
        }
        
        .card-icon {
            width: 80px;
            height: 80px;
            background: var(--primary-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 2rem;
            color: var(--primary-black);
        }
        
        .card-content {
            flex: 1;
        }
        
        .card-content h3 {
            color: var(--primary-gold);
            font-size: 1.5rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        
        .card-content p {
            color: var(--text-white);
            opacity: 0.9;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        
        .feature-list {
            list-style: none;
            padding: 0;
            margin-bottom: 2rem;
        }
        
        .feature-list li {
            color: var(--text-white);
            opacity: 0.8;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .feature-list i {
            color: var(--primary-gold);
            font-size: 0.8rem;
        }
        
        .card-action {
            margin-top: auto;
        }
        
        .btn-card {
            background: var(--primary-gold);
            color: var(--primary-black);
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            transition: all 0.3s ease;
            width: 100%;
            text-align: center;
        }
        
        .btn-card:hover {
            background: #ffd700;
            transform: translateY(-2px);
            color: var(--primary-black);
        }
        
        .access-restricted {
            background: rgba(255, 215, 0, 0.1);
            color: var(--primary-gold);
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            display: block;
            text-align: center;
            border: 1px solid rgba(255, 215, 0, 0.3);
        }
        
        .cta-modern {
            padding: 4rem 0;
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
            text-align: center;
        }
        
        .cta-content h2 {
            font-size: 2.2rem;
            color: var(--primary-gold);
            margin-bottom: 1rem;
            font-weight: 700;
        }
        
        .cta-content p {
            font-size: 1.1rem;
            color: var(--text-white);
            opacity: 0.8;
            margin-bottom: 2rem;
        }
        
        .btn-cta {
            background: linear-gradient(45deg, var(--primary-gold), #ffd700);
            color: var(--primary-black);
            padding: 1.2rem 3rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
        }
        
        .btn-cta:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(255, 215, 0, 0.4);
            color: var(--primary-black);
        }
        
        /* Responsividade Global */
        @media (max-width: 1200px) {
            .container {
                padding-left: 20px;
                padding-right: 20px;
            }
        }
        
        @media (max-width: 992px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .parts-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .chat-container-modern {
                grid-template-columns: 1fr;
            }
            
            .mechanics-list {
                border-right: none;
                border-bottom: 1px solid rgba(255, 215, 0, 0.2);
            }
        }
        
        @media (max-width: 768px) {
            .container {
                padding-left: 15px;
                padding-right: 15px;
            }
            
            .profile-header {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }
            
            .cart-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .cart-item {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }
            
            .item-quantity {
                justify-content: center;
            }
            
            .vehicle-info {
                padding-left: 0;
                margin-top: 1rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .parts-grid {
                grid-template-columns: 1fr;
            }
            
            .features {
                grid-template-columns: 1fr;
            }
            
            .main-logo {
                max-width: 150px;
            }
            
            .selection-logo {
                max-width: 100px;
            }
            
            /* Modern Home Responsive */
            .hero-title {
                font-size: 2.2rem;
            }
            
            .hero-description h2 {
                font-size: 1.6rem;
            }
            
            .hero-actions {
                justify-content: center;
                flex-direction: column;
                align-items: center;
            }
            
            .btn-modern {
                padding: 0.8rem 1.5rem;
                font-size: 0.9rem;
                width: 100%;
                max-width: 250px;
            }
            
            .hero-visual {
                height: 250px;
                margin-top: 2rem;
            }
            
            .card-float {
                padding: 0.8rem;
                font-size: 0.8rem;
            }
            
            .section-header h2 {
                font-size: 1.8rem;
            }
            
            .feature-card-modern {
                margin-bottom: 2rem;
            }
            
            .cta-content h2 {
                font-size: 1.6rem;
            }
            
            .btn-cta {
                padding: 1rem 2rem;
                font-size: 1rem;
            }
        }
        
        @media (max-width: 576px) {
            .container {
                padding-left: 10px;
                padding-right: 10px;
            }
            
            .hero-title {
                font-size: 1.8rem;
            }
            
            .hero-description h2 {
                font-size: 1.4rem;
            }
            
            .section-header h2 {
                font-size: 1.5rem;
            }
            
            .card-float {
                padding: 0.6rem;
                font-size: 0.7rem;
            }
            
            .card-float i {
                font-size: 1.5rem;
            }
            
            .btn-modern {
                padding: 0.7rem 1.2rem;
                font-size: 0.85rem;
            }
            
            .cta-content h2 {
                font-size: 1.4rem;
            }
            
            .btn-cta {
                padding: 0.8rem 1.5rem;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 480px) {
            .hero-title {
                font-size: 1.6rem;
            }
            
            .hero-description h2 {
                font-size: 1.2rem;
            }
            
            .section-header h2 {
                font-size: 1.3rem;
            }
            
            .hero-visual {
                height: 200px;
            }
            
            .card-float {
                padding: 0.5rem;
                font-size: 0.65rem;
            }
            
            .card-float i {
                font-size: 1.2rem;
            }
        }
        
        /* Correções finais para eliminar bordas pretas */
        .mobile-device {
            width: 100% !important;
            max-width: 100% !important;
            overflow-x: hidden !important;
        }
        
        .mobile-device .container,
        .mobile-device .container-fluid {
            width: 100% !important;
            max-width: 100% !important;
            padding-left: 10px !important;
            padding-right: 10px !important;
        }
        
        /* Selection Page Styles */
        .selection-modern {
            background-color: var(--primary-black);
            min-height: 100vh;
        }
        
        .selection-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .selection-logo {
            width: 120px;
            height: auto;
            margin-bottom: 1.5rem;
            filter: drop-shadow(0 4px 12px rgba(255, 215, 0, 0.4));
        }
        
        .selection-header h1 {
            font-size: 2.5rem;
            color: var(--primary-gold);
            margin-bottom: 1rem;
            font-weight: 700;
        }
        
        .selection-header p {
            font-size: 1.1rem;
            color: var(--text-white);
            opacity: 0.8;
        }
        
        .alert-modern {
            background: linear-gradient(135deg, rgba(40, 167, 69, 0.1), rgba(40, 167, 69, 0.05));
            border: 1px solid #28a745;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .alert-modern i {
            color: #28a745;
            font-size: 1.2rem;
        }
        
        .alert-modern span {
            color: var(--text-white);
        }
        
        .selection-cards {
            margin-bottom: 3rem;
        }
        
        .profile-card {
            background: linear-gradient(145deg, rgba(255, 215, 0, 0.08), rgba(255, 215, 0, 0.03));
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 20px;
            padding: 2.5rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .profile-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-gold), #ffd700);
        }
        
        .profile-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(255, 215, 0, 0.2);
            border-color: var(--primary-gold);
        }
        
        .card-background {
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(255, 215, 0, 0.1) 0%, transparent 70%);
        }
        
        .profile-card .card-icon {
            width: 80px;
            height: 80px;
            background: var(--primary-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 2rem;
            color: var(--primary-black);
            position: relative;
            z-index: 2;
        }
        
        .profile-card .card-content {
            flex: 1;
            position: relative;
            z-index: 2;
        }
        
        .profile-card h3 {
            color: var(--primary-gold);
            font-size: 1.5rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        
        .profile-card p {
            color: var(--text-white);
            opacity: 0.9;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        
        .benefits-list {
            list-style: none;
            padding: 0;
            margin-bottom: 2rem;
        }
        
        .benefits-list li {
            color: var(--text-white);
            opacity: 0.8;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .benefits-list i {
            color: var(--primary-gold);
            font-size: 0.9rem;
        }
        
        .btn-profile {
            padding: 1rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            width: 100%;
        }
        
        .btn-profile.primary {
            background: var(--primary-gold);
            color: var(--primary-black);
        }
        
        .btn-profile.primary:hover {
            background: #ffd700;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 215, 0, 0.4);
            color: var(--primary-black);
        }
        
        .btn-profile.secondary {
            background: transparent;
            color: var(--primary-gold);
            border-color: var(--primary-gold);
        }
        
        .btn-profile.secondary:hover {
            background: var(--primary-gold);
            color: var(--primary-black);
            transform: translateY(-3px);
        }
        
        .selection-footer {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }
        
        .login-prompt {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .login-prompt span {
            color: var(--text-white);
            opacity: 0.8;
        }
        
        .login-link {
            color: var(--primary-gold);
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .login-link:hover {
            color: #ffd700;
            transform: translateX(5px);
        }
        
        .back-link {
            color: var(--text-white);
            text-decoration: none;
            opacity: 0.7;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            opacity: 1;
            color: var(--primary-gold);
            transform: translateX(-5px);
        }
        
        /* Register Form Styles */
        .register-modern {
            background-color: var(--primary-black);
            min-height: 100vh;
        }
        
        .register-card {
            background: linear-gradient(145deg, rgba(255, 215, 0, 0.08), rgba(255, 215, 0, 0.03));
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 20px;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
        }
        
        .register-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-gold), #ffd700);
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .profile-badge {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
        }
        
        .profile-badge.client {
            background: linear-gradient(145deg, #007bff, #0056b3);
            color: white;
        }
        
        .profile-badge.mechanic {
            background: linear-gradient(145deg, var(--primary-gold), #ffd700);
            color: var(--primary-black);
        }
        
        .register-header h2 {
            color: var(--primary-gold);
            font-size: 2rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }
        
        .register-header p {
            color: var(--text-white);
            opacity: 0.8;
            margin-bottom: 1rem;
        }
        
        .approval-notice {
            background: rgba(255, 193, 7, 0.1);
            border: 1px solid rgba(255, 193, 7, 0.3);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }
        
        .approval-notice i {
            color: #ffc107;
        }
        
        .approval-notice span {
            color: var(--text-white);
            opacity: 0.9;
        }
        
        .form-section {
            margin-bottom: 2rem;
        }
        
        .form-section h6 {
            color: var(--primary-gold);
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid rgba(255, 215, 0, 0.2);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            color: var(--text-white);
            font-weight: 500;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .input-wrapper i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-gold);
            z-index: 2;
        }
        
        .form-input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            background: rgba(255, 215, 0, 0.05);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 12px;
            color: var(--text-white);
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--primary-gold);
            background: rgba(255, 215, 0, 0.1);
            box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.1);
        }
        
        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
        
        .form-input.error {
            border-color: #dc3545;
            background: rgba(220, 53, 69, 0.05);
        }
        
        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .file-upload-wrapper {
            position: relative;
        }
        
        .file-input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .file-upload-area {
            border: 2px dashed rgba(255, 215, 0, 0.5);
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            background: rgba(255, 215, 0, 0.02);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            cursor: pointer;
        }
        
        .file-upload-area:hover {
            border-color: var(--primary-gold);
            background: rgba(255, 215, 0, 0.05);
        }
        
        .file-upload-area i {
            font-size: 3rem;
            color: var(--primary-gold);
        }
        
        .upload-text strong {
            color: var(--text-white);
            display: block;
            margin-bottom: 0.5rem;
        }
        
        .upload-text span {
            color: var(--text-white);
            opacity: 0.7;
            font-size: 0.9rem;
        }
        
        .file-name {
            background: rgba(255, 215, 0, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 8px;
            padding: 1rem;
            color: var(--text-white);
            text-align: center;
        }
        
        .form-help {
            margin-top: 0.5rem;
            font-size: 0.875rem;
            color: var(--text-white);
            opacity: 0.7;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .form-help i {
            color: var(--primary-gold);
        }
        
        .btn-submit {
            width: 100%;
            padding: 1.2rem 2rem;
            background: linear-gradient(45deg, var(--primary-gold), #ffd700);
            color: var(--primary-black);
            border: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(255, 215, 0, 0.4);
        }
        
        .register-footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 215, 0, 0.2);
        }
        
        @media (max-width: 768px) {
            .selection-header h1 {
                font-size: 2rem;
            }
            
            .profile-card {
                padding: 2rem;
                margin-bottom: 2rem;
            }
            
            .register-card {
                padding: 2rem;
                margin: 1rem;
            }
            
            .register-header h2 {
                font-size: 1.5rem;
            }
        }
        
        .selection-logo {
            max-width: 150px;
            height: auto;
            filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.5));
        }
        
        @media (max-width: 768px) {
            .features {
                grid-template-columns: 1fr;
            }
            
            .main-logo {
                max-width: 200px;
            }
            
            .selection-logo {
                max-width: 100px;
            }
            
            .hero-logo {
                width: 120px;
            }
            
            .brand-logo img {
                width: 80px;
                height: 80px;
            }
        }
    </style>
</head>
<body>
    @yield('content')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/mobile-fixes.js') }}"></script>
</body>
</html>