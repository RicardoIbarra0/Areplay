<!DOCTYPE html>
<html lang="es">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AREPLAY - Sistema de Ventas</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #0dcaf0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --border-radius: 0.5rem;
            --box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            --transition: all 0.15s ease-in-out;
        }
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0;
        }
        
        .hero-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 1rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 3rem;
            text-align: center;
            max-width: 600px;
            width: 100%;
        }
        
        .hero-logo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin-bottom: 2rem;
        }
        
        .feature-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 0.75rem;
            padding: 2rem;
            text-align: center;
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
        }
        
        .fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .btn-custom {
            border-radius: 0.5rem;
            font-weight: 500;
            padding: 0.75rem 2rem;
            transition: var(--transition);
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
        }
            </style>
    </head>
<body>
    <div class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="hero-content fade-in">
                        <img src="/images/areplay_logo.png" alt="AREPLAY Logo" class="hero-logo">
                        
                        <h1 class="display-4 fw-bold text-dark mb-3">
                            Sistema de Ventas AREPLAY
                        </h1>
                        
                        <p class="lead text-muted mb-4">
                            Gestiona tu negocio de manera eficiente con nuestro sistema completo de ventas, 
                            inventario y reportes en tiempo real.
                        </p>
                        
                        <div class="d-flex gap-3 justify-content-center mb-4">
                            <a href="{{ route('login') }}" class="btn btn-primary btn-custom">
                                <i class="fas fa-sign-in-alt me-2"></i> Iniciar Sesión
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-primary btn-custom">
                                <i class="fas fa-user-plus me-2"></i> Registrarse
                            </a>
                        </div>
                        
                        <div class="row g-4 mt-4">
                            <div class="col-md-4">
                                <div class="feature-card">
                                    <div class="feature-icon bg-primary bg-gradient text-white">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <h5 class="fw-bold">Reportes Avanzados</h5>
                                    <p class="text-muted small">Análisis detallado de ventas y ganancias</p>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="feature-card">
                                    <div class="feature-icon bg-success bg-gradient text-white">
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                    <h5 class="fw-bold">Gestión de Ventas</h5>
                                    <p class="text-muted small">Proceso de venta rápido y eficiente</p>
                                </div>
                </div>
                            
                            <div class="col-md-4">
                                <div class="feature-card">
                                    <div class="feature-icon bg-info bg-gradient text-white">
                                        <i class="fas fa-users-cog"></i>
                                    </div>
                                    <h5 class="fw-bold">Control de Acceso</h5>
                                    <p class="text-muted small">Roles y permisos personalizables</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt me-1"></i>
                                Sistema seguro con autenticación y control de acceso
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
