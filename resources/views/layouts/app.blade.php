<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema de Ventas AREPLAY')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/main.css', 'resources/js/app.js'])
    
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
            
            /* Variables para modo claro */
            --bg-color: #f8f9fa;
            --card-bg: #ffffff;
            --text-color: #212529;
            --text-muted: #6c757d;
            --border-color: #dee2e6;
            --hover-bg: rgba(13, 110, 253, 0.1);
        }
        
        [data-theme="dark"] {
            /* Variables para modo oscuro */
            --bg-color: #1a1a1a;
            --card-bg: #2d2d2d;
            --text-color: #ffffff;
            --text-muted: #adb5bd;
            --border-color: #404040;
            --hover-bg: rgba(255, 255, 255, 0.1);
        }
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            font-size: 0.875rem;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        
        .navbar {
            background: var(--card-bg) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .nav-link {
            font-weight: 500;
            color: #495057 !important;
            transition: var(--transition);
            border-radius: 0.375rem;
            padding: 0.5rem 1rem !important;
        }
        
        [data-theme="dark"] .nav-link:not(.sidebar .nav-link) {
            color: var(--text-color) !important;
        }
        
        .nav-link:hover {
            background-color: var(--hover-bg);
            color: var(--primary-color) !important;
        }
        
        [data-theme="dark"] .nav-link:hover:not(.sidebar .nav-link) {
            background-color: var(--hover-bg);
            color: var(--primary-color) !important;
        }
        
        .nav-link.active {
            background-color: var(--primary-color);
            color: white !important;
        }
        
        [data-theme="dark"] .nav-link.active:not(.sidebar .nav-link) {
            background-color: var(--primary-color);
            color: white !important;
        }
        
        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            transition: var(--transition);
        }
        
        .card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }
        
        .btn {
            border-radius: var(--border-radius);
            font-weight: 500;
            transition: var(--transition);
        }
        
        .btn:hover {
            transform: translateY(-1px);
        }
        
        .table {
            border-radius: var(--border-radius);
            overflow: hidden;
        }
        
        .table thead th {
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            color: #495057;
            background-color: #f8f9fa;
        }
        
        .badge {
            font-weight: 500;
        }

        /* Pagination - Estilo simple con botones */
        .pagination {
            margin: 0;
            padding: 0;
        }
        
        /* Si hay estilos legacy de paginación, ocultarlos */
        nav[aria-label="Paginación"] ul.pagination {
            display: none;
        }
        
        /* User dropdown styles */
        .dropdown-menu {
            min-width: 200px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            border: none;
            border-radius: 0.5rem;
        }
        
        .dropdown-item {
            padding: 0.5rem 1rem;
            transition: all 0.2s ease;
        }
        
        .dropdown-item:hover {
            background-color: #f8f9fa;
            transform: translateX(2px);
        }
        
        .dropdown-item.text-danger:hover {
            background-color: #f8d7da;
            color: #721c24 !important;
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        [data-theme="dark"] .sidebar {
            background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8) !important;
            border-radius: 0.5rem;
            margin: 0.25rem 0;
        }
        
        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            color: white !important;
        }
        
        .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.2);
            color: white !important;
        }
        
        .main-content {
            background-color: var(--bg-color);
            min-height: 100vh;
        }
        
        /* Modo oscuro - Cards */
        [data-theme="dark"] .card {
            background-color: var(--card-bg);
            border-color: var(--border-color);
            color: var(--text-color);
        }
        
        [data-theme="dark"] .card-header {
            background-color: var(--card-bg);
            border-bottom-color: var(--border-color);
            color: var(--text-color);
        }
        
        [data-theme="dark"] .card-body {
            background-color: var(--card-bg);
            color: var(--text-color);
        }
        
        /* Modo oscuro - Inputs y Forms */
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background-color: #1a1a1a;
            border-color: var(--border-color);
            color: var(--text-color);
        }
        
        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus {
            background-color: #1a1a1a;
            border-color: var(--primary-color);
            color: var(--text-color);
        }
        
        /* Modo oscuro - Tables */
        [data-theme="dark"] .table {
            color: var(--text-color);
            background-color: transparent;
        }
        
        /* Headers de tabla - todos los casos */
        [data-theme="dark"] .table thead th,
        [data-theme="dark"] .table thead td {
            background-color: #2d2d2d !important;
            border-color: var(--border-color) !important;
            color: var(--text-color) !important;
        }
        
        /* Filas del cuerpo */
        [data-theme="dark"] .table tbody tr {
            border-color: var(--border-color);
            background-color: transparent;
        }
        
        /* Celdas del cuerpo */
        [data-theme="dark"] .table tbody td,
        [data-theme="dark"] .table tbody th {
            background-color: transparent !important;
            border-color: var(--border-color);
            color: var(--text-color) !important;
        }
        
        /* Hover en filas */
        [data-theme="dark"] .table-hover tbody tr:hover,
        [data-theme="dark"] .table tbody tr:hover {
            background-color: #3d3d3d !important;
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .table-hover tbody tr:hover td,
        [data-theme="dark"] .table tbody tr:hover td,
        [data-theme="dark"] .table tbody tr:hover th {
            background-color: #3d3d3d !important;
            color: var(--text-color) !important;
        }
        
        /* Texto en celdas */
        [data-theme="dark"] .table tbody tr td,
        [data-theme="dark"] .table tbody tr th {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .table tbody tr td small,
        [data-theme="dark"] .table tbody tr td span.text-muted {
            color: var(--text-muted) !important;
        }
        
        [data-theme="dark"] .table tbody tr td h6,
        [data-theme="dark"] .table tbody tr td h5,
        [data-theme="dark"] .table tbody tr td h4,
        [data-theme="dark"] .table tbody tr td .fw-bold,
        [data-theme="dark"] .table tbody tr td .fw-semibold {
            color: var(--text-color) !important;
        }
        
        /* Filas vacías o especiales */
        [data-theme="dark"] .table tbody tr.empty-row td,
        [data-theme="dark"] .table tbody tr[colspan] td,
        [data-theme="dark"] .table tbody tr td[colspan] {
            background-color: transparent !important;
            color: var(--text-muted) !important;
        }
        
        /* Contenido estructurado en celdas */
        [data-theme="dark"] .table tbody tr td .d-flex,
        [data-theme="dark"] .table tbody tr td div {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .table tbody tr td .d-flex h6,
        [data-theme="dark"] .table tbody tr td div h6,
        [data-theme="dark"] .table tbody tr td .d-flex h5,
        [data-theme="dark"] .table tbody tr td div h5 {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .table tbody tr td .d-flex small,
        [data-theme="dark"] .table tbody tr td div small {
            color: var(--text-muted) !important;
        }
        
        /* Modo oscuro - Texto de éxito, peligro, etc en tablas */
        [data-theme="dark"] .table tbody tr td .text-success {
            color: #86f5b8 !important;
        }
        
        [data-theme="dark"] .table tbody tr td .text-danger {
            color: #ff8a95 !important;
        }
        
        [data-theme="dark"] .table tbody tr td .text-primary {
            color: #7ab3f0 !important;
        }
        
        [data-theme="dark"] .table tbody tr td .text-warning {
            color: #ffd54f !important;
        }
        
        [data-theme="dark"] .table tbody tr td .text-info {
            color: #a0e7ff !important;
        }
        
        /* Modo oscuro - Bordes de tabla más visibles */
        [data-theme="dark"] .table td,
        [data-theme="dark"] .table th {
            border-color: var(--border-color) !important;
        }
        
        /* Tablas pequeñas también */
        [data-theme="dark"] .table-sm thead th,
        [data-theme="dark"] .table-sm tbody td {
            background-color: transparent !important;
            color: var(--text-color) !important;
        }
        
        /* Modo oscuro - Dropdowns */
        [data-theme="dark"] .dropdown-menu {
            background-color: var(--card-bg);
            border-color: var(--border-color);
        }
        
        [data-theme="dark"] .dropdown-item {
            color: var(--text-color);
        }
        
        [data-theme="dark"] .dropdown-item:hover {
            background-color: var(--hover-bg);
            color: var(--text-color);
        }
        
        /* Modo oscuro - Alerts */
        [data-theme="dark"] .alert {
            border-color: var(--border-color);
        }
        
        [data-theme="dark"] .alert-info {
            background-color: rgba(13, 202, 240, 0.2);
            border-color: rgba(13, 202, 240, 0.3);
            color: #a0e7ff;
        }
        
        [data-theme="dark"] .alert-success {
            background-color: rgba(25, 135, 84, 0.2);
            border-color: rgba(25, 135, 84, 0.3);
            color: #86f5b8;
        }
        
        [data-theme="dark"] .alert-warning {
            background-color: rgba(255, 193, 7, 0.2);
            border-color: rgba(255, 193, 7, 0.3);
            color: #ffd54f;
        }
        
        [data-theme="dark"] .alert-danger {
            background-color: rgba(220, 53, 69, 0.2);
            border-color: rgba(220, 53, 69, 0.3);
            color: #ff8a95;
        }
        
        /* Modo oscuro - Text */
        [data-theme="dark"] .text-muted {
            color: var(--text-muted) !important;
        }
        
        [data-theme="dark"] .text-dark {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] h1, 
        [data-theme="dark"] h2, 
        [data-theme="dark"] h3, 
        [data-theme="dark"] h4, 
        [data-theme="dark"] h5, 
        [data-theme="dark"] h6 {
            color: var(--text-color);
        }
        
        /* Modo oscuro - Backgrounds hardcodeados */
        [data-theme="dark"] .bg-white {
            background-color: var(--card-bg) !important;
        }
        
        [data-theme="dark"] .bg-light {
            background-color: #2d2d2d !important;
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .table-light {
            background-color: #2d2d2d !important;
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .table-light th {
            color: var(--text-color) !important;
        }
        
        /* Modo oscuro - Badges con bg-light text-dark */
        [data-theme="dark"] .badge.bg-light {
            background-color: #404040 !important;
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .badge.bg-light.text-dark {
            background-color: #404040 !important;
            color: var(--text-color) !important;
        }
        
        /* Modo oscuro - Modales */
        [data-theme="dark"] .modal-content {
            background-color: var(--card-bg);
            border-color: var(--border-color);
            color: var(--text-color);
        }
        
        [data-theme="dark"] .modal-header {
            background-color: var(--card-bg);
            border-bottom-color: var(--border-color);
            color: var(--text-color);
        }
        
        [data-theme="dark"] .modal-body {
            background-color: var(--card-bg);
            color: var(--text-color);
        }
        
        [data-theme="dark"] .modal-footer {
            background-color: var(--card-bg);
            border-top-color: var(--border-color);
        }
        
        [data-theme="dark"] .btn-close {
            filter: invert(1);
        }
        
        /* Modo oscuro - Input groups */
        [data-theme="dark"] .input-group-text {
            background-color: #1a1a1a;
            border-color: var(--border-color);
            color: var(--text-color);
        }
        
        /* Modo oscuro - List groups */
        [data-theme="dark"] .list-group-item {
            background-color: var(--card-bg);
            border-color: var(--border-color);
            color: var(--text-color);
        }
        
        [data-theme="dark"] .list-group-item:hover {
            background-color: var(--hover-bg);
            color: var(--text-color);
        }
        
        /* Modo oscuro - Accordion */
        [data-theme="dark"] .accordion-item {
            background-color: var(--card-bg);
            border-color: var(--border-color);
        }
        
        [data-theme="dark"] .accordion-button {
            background-color: var(--card-bg);
            color: var(--text-color);
        }
        
        [data-theme="dark"] .accordion-button:not(.collapsed) {
            background-color: var(--hover-bg);
            color: var(--text-color);
        }
        
        [data-theme="dark"] .accordion-button::after {
            filter: invert(1);
        }
        
        [data-theme="dark"] .accordion-body {
            background-color: var(--card-bg);
            color: var(--text-color);
        }
        
        /* Modo oscuro - Botones sólidos - Asegurar texto blanco visible */
        [data-theme="dark"] .btn-primary {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: #ffffff !important;
        }
        
        [data-theme="dark"] .btn-primary:hover {
            background-color: #0a58ca !important;
            border-color: #0a58ca !important;
            color: #ffffff !important;
        }
        
        [data-theme="dark"] .btn-success {
            background-color: var(--success-color) !important;
            border-color: var(--success-color) !important;
            color: #ffffff !important;
        }
        
        [data-theme="dark"] .btn-success:hover {
            background-color: #157347 !important;
            border-color: #157347 !important;
            color: #ffffff !important;
        }
        
        [data-theme="dark"] .btn-danger {
            background-color: var(--danger-color) !important;
            border-color: var(--danger-color) !important;
            color: #ffffff !important;
        }
        
        [data-theme="dark"] .btn-danger:hover {
            background-color: #bb2d3b !important;
            border-color: #bb2d3b !important;
            color: #ffffff !important;
        }
        
        [data-theme="dark"] .btn-warning {
            background-color: var(--warning-color) !important;
            border-color: var(--warning-color) !important;
            color: #000000 !important;
        }
        
        [data-theme="dark"] .btn-warning:hover {
            background-color: #ffca2c !important;
            border-color: #ffca2c !important;
            color: #000000 !important;
        }
        
        [data-theme="dark"] .btn-info {
            background-color: var(--info-color) !important;
            border-color: var(--info-color) !important;
            color: #000000 !important;
        }
        
        [data-theme="dark"] .btn-info:hover {
            background-color: #31d2f2 !important;
            border-color: #31d2f2 !important;
            color: #000000 !important;
        }
        
        [data-theme="dark"] .btn-secondary {
            background-color: #6c757d !important;
            border-color: #6c757d !important;
            color: #ffffff !important;
        }
        
        [data-theme="dark"] .btn-secondary:hover {
            background-color: #5c636a !important;
            border-color: #5c636a !important;
            color: #ffffff !important;
        }
        
        /* Modo oscuro - Botones outline - Mejorar contraste del texto */
        [data-theme="dark"] .btn-outline-primary {
            border-color: var(--primary-color) !important;
            color: #7ab3f0 !important;
            background-color: transparent !important;
        }
        
        [data-theme="dark"] .btn-outline-primary:hover {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: #ffffff !important;
        }
        
        [data-theme="dark"] .btn-outline-secondary {
            border-color: #6c757d !important;
            color: #ced4da !important;
            background-color: transparent !important;
        }
        
        [data-theme="dark"] .btn-outline-secondary:hover {
            background-color: #6c757d !important;
            border-color: #6c757d !important;
            color: #ffffff !important;
        }
        
        /* Modo oscuro - Cards con headers específicos */
        [data-theme="dark"] .card-header.bg-white {
            background-color: var(--card-bg) !important;
            border-bottom-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] .card-header.bg-warning {
            background-color: rgba(255, 193, 7, 0.2) !important;
            border-color: rgba(255, 193, 7, 0.3) !important;
        }
        
        [data-theme="dark"] .card-header.bg-primary {
            background-color: var(--primary-color) !important;
        }
        
        /* Modo oscuro - Links */
        [data-theme="dark"] a {
            color: #5d9cec;
        }
        
        [data-theme="dark"] a:hover {
            color: #7ab3f0;
        }
        
        /* Modo oscuro - Breadcrumbs si existen */
        [data-theme="dark"] .breadcrumb {
            background-color: var(--card-bg);
        }
        
        [data-theme="dark"] .breadcrumb-item a {
            color: #5d9cec;
        }
        
        /* Modo oscuro - Textarea */
        [data-theme="dark"] textarea.form-control {
            background-color: #1a1a1a;
            border-color: var(--border-color);
            color: var(--text-color);
        }
        
        [data-theme="dark"] textarea.form-control:focus {
            background-color: #1a1a1a;
            border-color: var(--primary-color);
            color: var(--text-color);
        }
        
        /* Modo oscuro - Small text */
        [data-theme="dark"] small {
            color: var(--text-muted);
        }
        
        /* Modo oscuro - Horizontal rules */
        [data-theme="dark"] hr {
            border-color: var(--border-color);
            opacity: 0.3;
        }
        
        /* Modo oscuro - Shadows ajustados */
        [data-theme="dark"] .shadow-sm {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.5) !important;
        }
        
        [data-theme="dark"] .shadow {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.5) !important;
        }
        
        /* Modo oscuro - Placeholders de inputs */
        [data-theme="dark"] .form-control::placeholder {
            color: var(--text-muted);
            opacity: 0.7;
        }
        
        /* Modo oscuro - Border colors */
        [data-theme="dark"] .border-0 {
            border-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] .border {
            border-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] .border-bottom {
            border-bottom-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] .border-top {
            border-top-color: var(--border-color) !important;
        }
        
        /* Modo oscuro - Stats cards con gradientes */
        [data-theme="dark"] .stats-card {
            background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
        }
        
        /* Modo oscuro - Input range si se usa */
        [data-theme="dark"] input[type="range"] {
            background-color: var(--border-color);
        }
        
        [data-theme="dark"] input[type="range"]::-webkit-slider-thumb {
            background-color: var(--primary-color);
        }
        
        [data-theme="dark"] input[type="range"]::-moz-range-thumb {
            background-color: var(--primary-color);
        }
        
        /* Modo oscuro - Labels */
        [data-theme="dark"] .form-label,
        [data-theme="dark"] label {
            color: var(--text-color);
        }
        
        /* Modo oscuro - Checkboxes y Radios */
        [data-theme="dark"] .form-check-input {
            background-color: #1a1a1a;
            border-color: var(--border-color);
        }
        
        [data-theme="dark"] .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        [data-theme="dark"] .form-check-label {
            color: var(--text-color);
        }
        
        /* Modo oscuro - Buttons outline mejorados - Mejor contraste */
        [data-theme="dark"] .btn-outline-success {
            border-color: var(--success-color) !important;
            color: #86f5b8 !important;
            background-color: transparent !important;
        }
        
        [data-theme="dark"] .btn-outline-success:hover {
            background-color: var(--success-color) !important;
            border-color: var(--success-color) !important;
            color: #ffffff !important;
        }
        
        [data-theme="dark"] .btn-outline-danger {
            border-color: var(--danger-color) !important;
            color: #ff8a95 !important;
            background-color: transparent !important;
        }
        
        [data-theme="dark"] .btn-outline-danger:hover {
            background-color: var(--danger-color) !important;
            border-color: var(--danger-color) !important;
            color: #ffffff !important;
        }
        
        [data-theme="dark"] .btn-outline-warning {
            border-color: var(--warning-color) !important;
            color: #ffd54f !important;
            background-color: transparent !important;
        }
        
        [data-theme="dark"] .btn-outline-warning:hover {
            background-color: var(--warning-color) !important;
            border-color: var(--warning-color) !important;
            color: #000000 !important;
        }
        
        [data-theme="dark"] .btn-outline-info {
            border-color: var(--info-color) !important;
            color: #a0e7ff !important;
            background-color: transparent !important;
        }
        
        [data-theme="dark"] .btn-outline-info:hover {
            background-color: var(--info-color) !important;
            border-color: var(--info-color) !important;
            color: #000000 !important;
        }
        
        /* Modo oscuro - Botones outline adicionales */
        [data-theme="dark"] .btn-outline-dark {
            border-color: #212529 !important;
            color: #ced4da !important;
            background-color: transparent !important;
        }
        
        [data-theme="dark"] .btn-outline-dark:hover {
            background-color: #212529 !important;
            border-color: #212529 !important;
            color: #ffffff !important;
        }
        
        [data-theme="dark"] .btn-outline-light {
            border-color: #f8f9fa !important;
            color: #ffffff !important;
            background-color: transparent !important;
        }
        
        [data-theme="dark"] .btn-outline-light:hover {
            background-color: #f8f9fa !important;
            border-color: #f8f9fa !important;
            color: #000000 !important;
        }
        
        /* Modo oscuro - Disabled buttons */
        [data-theme="dark"] .btn:disabled,
        [data-theme="dark"] .btn.disabled {
            opacity: 0.6;
        }
        
        /* Modo oscuro - Botones pequeños y grandes también */
        [data-theme="dark"] .btn-sm.btn-primary,
        [data-theme="dark"] .btn-sm.btn-success,
        [data-theme="dark"] .btn-sm.btn-danger,
        [data-theme="dark"] .btn-sm.btn-warning,
        [data-theme="dark"] .btn-sm.btn-info,
        [data-theme="dark"] .btn-sm.btn-secondary {
            color: inherit !important;
        }
        
        [data-theme="dark"] .btn-lg.btn-primary,
        [data-theme="dark"] .btn-lg.btn-success,
        [data-theme="dark"] .btn-lg.btn-danger,
        [data-theme="dark"] .btn-lg.btn-warning,
        [data-theme="dark"] .btn-lg.btn-info,
        [data-theme="dark"] .btn-lg.btn-secondary {
            color: inherit !important;
        }
        
        /* Modo oscuro - Botones en grupos */
        [data-theme="dark"] .btn-group .btn-primary,
        [data-theme="dark"] .btn-group .btn-success,
        [data-theme="dark"] .btn-group .btn-danger {
            color: inherit !important;
        }
        
        /* Modo oscuro - Texto dentro de botones (incluyendo iconos) */
        [data-theme="dark"] .btn i,
        [data-theme="dark"] .btn .fas,
        [data-theme="dark"] .btn .fa,
        [data-theme="dark"] .btn .far {
            color: inherit !important;
        }
        
        /* Modo oscuro - Asegurar que el texto de botones siempre sea legible */
        [data-theme="dark"] .btn:not(.btn-primary):not(.btn-success):not(.btn-danger):not(.btn-warning):not(.btn-info):not(.btn-secondary):not(.btn-outline-primary):not(.btn-outline-success):not(.btn-outline-danger):not(.btn-outline-warning):not(.btn-outline-info):not(.btn-outline-secondary) {
            color: var(--text-color) !important;
        }
        
        /* Modo oscuro - Links que parecen botones */
        [data-theme="dark"] a.btn-primary,
        [data-theme="dark"] a.btn-success,
        [data-theme="dark"] a.btn-danger,
        [data-theme="dark"] a.btn-warning,
        [data-theme="dark"] a.btn-info,
        [data-theme="dark"] a.btn-secondary {
            color: inherit !important;
        }
        
        /* Modo oscuro - Badges específicos */
        [data-theme="dark"] .badge.bg-secondary {
            background-color: #404040 !important;
            color: var(--text-color) !important;
        }
        
        /* Modo oscuro - Tooltips y Popovers */
        [data-theme="dark"] .tooltip .tooltip-inner {
            background-color: var(--card-bg);
            color: var(--text-color);
            border: 1px solid var(--border-color);
        }
        
        [data-theme="dark"] .popover {
            background-color: var(--card-bg);
            border-color: var(--border-color);
            color: var(--text-color);
        }
        
        [data-theme="dark"] .popover-header {
            background-color: var(--card-bg);
            border-bottom-color: var(--border-color);
            color: var(--text-color);
        }
        
        [data-theme="dark"] .popover-body {
            background-color: var(--card-bg);
            color: var(--text-color);
        }
        
        /* Modo oscuro - Progress bars */
        [data-theme="dark"] .progress {
            background-color: #1a1a1a;
        }
        
        /* Modo oscuro - Spinners */
        [data-theme="dark"] .spinner-border,
        [data-theme="dark"] .spinner-grow {
            border-color: var(--primary-color);
        }
        
        /* Modo oscuro - Navbar si se usa */
        [data-theme="dark"] .navbar-light {
            background-color: var(--card-bg) !important;
            border-color: var(--border-color);
        }
        
        /* Modo oscuro - Offcanvas */
        [data-theme="dark"] .offcanvas {
            background-color: var(--card-bg);
            color: var(--text-color);
        }
        
        [data-theme="dark"] .offcanvas-header {
            border-bottom-color: var(--border-color);
        }
        
        [data-theme="dark"] .offcanvas-body {
            color: var(--text-color);
        }
        
        /* Modo oscuro - Top bar */
        [data-theme="dark"] .top-bar,
        [data-theme="dark"] [class*="bg-white"].shadow-sm {
            background-color: var(--card-bg) !important;
            border-bottom-color: var(--border-color) !important;
        }
        
        /* Modo oscuro - Cards específicas */
        [data-theme="dark"] .card.border-0 {
            border-color: var(--border-color) !important;
        }
        
        /* Modo oscuro - Hover en dropdown items */
        [data-theme="dark"] .dropdown-item:hover,
        [data-theme="dark"] .dropdown-item:focus {
            background-color: var(--hover-bg);
            color: var(--text-color);
        }
        
        /* Modo oscuro - Dropdown dividers */
        [data-theme="dark"] .dropdown-divider {
            border-top-color: var(--border-color);
            opacity: 0.5;
        }
        
        /* Modo oscuro - Dropdown headers */
        [data-theme="dark"] .dropdown-header {
            color: var(--text-muted);
        }
        
        /* Modo oscuro - Input group addons */
        [data-theme="dark"] .input-group-text {
            background-color: #1a1a1a;
            border-color: var(--border-color);
            color: var(--text-color);
        }
        
        /* Modo oscuro - Form validation */
        [data-theme="dark"] .is-invalid {
            border-color: var(--danger-color) !important;
        }
        
        [data-theme="dark"] .is-valid {
            border-color: var(--success-color) !important;
        }
        
        [data-theme="dark"] .invalid-feedback,
        [data-theme="dark"] .valid-feedback {
            color: var(--text-color);
        }
        
        /* Modo oscuro - Blockquote */
        [data-theme="dark"] blockquote {
            border-left-color: var(--border-color);
            color: var(--text-muted);
        }
        
        /* Modo oscuro - Code */
        [data-theme="dark"] code {
            background-color: #1a1a1a;
            color: #86f5b8;
        }
        
        [data-theme="dark"] pre {
            background-color: #1a1a1a;
            border-color: var(--border-color);
            color: var(--text-color);
        }
        
        /* Modo oscuro - Abbreviations */
        [data-theme="dark"] abbr {
            border-bottom-color: var(--border-color);
        }
        
        /* Modo oscuro - Mark/highlight */
        [data-theme="dark"] mark {
            background-color: rgba(255, 193, 7, 0.3);
            color: var(--text-color);
        }
        
        /* Modo oscuro - Divider mejorado */
        [data-theme="dark"] .divider,
        [data-theme="dark"] .dropdown-divider {
            border-color: var(--border-color);
        }
        
        /* Modo oscuro - Text selection */
        [data-theme="dark"] ::selection {
            background-color: rgba(13, 110, 253, 0.3);
            color: var(--text-color);
        }
        
        [data-theme="dark"] ::-moz-selection {
            background-color: rgba(13, 110, 253, 0.3);
            color: var(--text-color);
        }
        
        /* Modo oscuro - Scrollbar (opcional, para navegadores que lo soporten) */
        [data-theme="dark"] ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }
        
        [data-theme="dark"] ::-webkit-scrollbar-track {
            background: var(--bg-color);
        }
        
        [data-theme="dark"] ::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 5px;
        }
        
        [data-theme="dark"] ::-webkit-scrollbar-thumb:hover {
            background: #505050;
        }
        
        /* Modo oscuro - Focus states */
        [data-theme="dark"] *:focus {
            outline-color: var(--primary-color);
        }
        
        [data-theme="dark"] *:focus-visible {
            outline: 2px solid var(--primary-color);
            outline-offset: 2px;
        }
        
        /* Modo oscuro - Selected text en tablas */
        [data-theme="dark"] .table tbody tr.selected {
            background-color: rgba(13, 110, 253, 0.2);
        }
        
        /* Modo oscuro - Empty states */
        [data-theme="dark"] .empty-state,
        [data-theme="dark"] .text-center.text-muted {
            color: var(--text-muted) !important;
        }
        
        /* Modo oscuro - Override específicos para elementos comunes */
        [data-theme="dark"] .fw-bold,
        [data-theme="dark"] .fw-semibold,
        [data-theme="dark"] .fw-normal {
            color: var(--text-color);
        }
        
        [data-theme="dark"] .text-success {
            color: #86f5b8 !important;
        }
        
        [data-theme="dark"] .text-danger {
            color: #ff8a95 !important;
        }
        
        [data-theme="dark"] .text-warning {
            color: #ffd54f !important;
        }
        
        [data-theme="dark"] .text-info {
            color: #a0e7ff !important;
        }
        
        [data-theme="dark"] .text-primary {
            color: #7ab3f0 !important;
        }
        
        /* Modo oscuro - Mejorar visibilidad de botones outline */
        [data-theme="dark"] .btn-outline-primary.disabled,
        [data-theme="dark"] .btn-outline-secondary.disabled {
            opacity: 0.4;
            border-color: var(--border-color);
        }
        
        /* Modo oscuro - Mejorar contraste en listas */
        [data-theme="dark"] ul:not(.nav):not(.dropdown-menu) li,
        [data-theme="dark"] ol:not(.nav):not(.dropdown-menu) li {
            color: var(--text-color);
        }
        
        /* Modo oscuro - Párrafos */
        [data-theme="dark"] p {
            color: var(--text-color);
        }
        
        /* Modo oscuro - Strong y em */
        [data-theme="dark"] strong,
        [data-theme="dark"] b {
            color: var(--text-color);
        }
        
        [data-theme="dark"] em,
        [data-theme="dark"] i:not([class*="fa-"]):not([class*="icon-"]) {
            color: var(--text-color);
        }
        
        /* Modo oscuro - Espaciado y contenedores */
        [data-theme="dark"] .container,
        [data-theme="dark"] .container-fluid {
            background-color: transparent;
        }
        
        /* Modo oscuro - Row y col */
        [data-theme="dark"] .row {
            background-color: transparent;
        }
        
        /* Modo oscuro - Clearfix */
        [data-theme="dark"] .clearfix {
            color: var(--text-color);
        }
        
        /* Toggle Theme Button */
        .theme-toggle {
            position: relative;
            width: 50px;
            height: 26px;
            background-color: #ccc;
            border-radius: 13px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            border: none;
            padding: 0;
        }
        
        .theme-toggle.active {
            background-color: var(--primary-color);
        }
        
        .theme-toggle::before {
            content: '';
            position: absolute;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background-color: white;
            top: 2px;
            left: 2px;
            transition: transform 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .theme-toggle.active::before {
            transform: translateX(24px);
        }
        
        .theme-toggle i {
            position: absolute;
            font-size: 14px;
            top: 50%;
            transform: translateY(-50%);
            transition: opacity 0.3s ease;
        }
        
        .theme-toggle .fa-sun {
            left: 6px;
            color: #ffc107;
        }
        
        .theme-toggle .fa-moon {
            right: 6px;
            color: #6c757d;
        }
        
        .theme-toggle.active .fa-sun {
            opacity: 0;
        }
        
        .theme-toggle:not(.active) .fa-moon {
            opacity: 0;
        }
        
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .stats-card .card-body {
            padding: 1.5rem;
        }
        
             .stats-icon {
                 width: 3rem;
                 height: 3rem;
                 border-radius: 50%;
                 display: flex;
                 align-items: center;
                 justify-content: center;
                 background-color: rgba(255,255,255,0.2);
             }
             
             /* Animaciones adicionales */
             .fade-in-up {
                 animation: fadeInUp 0.6s ease-out;
             }
             
             @keyframes fadeInUp {
                 from {
                     opacity: 0;
                     transform: translateY(30px);
                 }
                 to {
                     opacity: 1;
                     transform: translateY(0);
                 }
             }
             
             .slide-in-left {
                 animation: slideInLeft 0.5s ease-out;
             }
             
             @keyframes slideInLeft {
                 from {
                     opacity: 0;
                     transform: translateX(-30px);
                 }
                 to {
                     opacity: 1;
                     transform: translateX(0);
                 }
             }
             
             .pulse-animation {
                 animation: pulse 2s infinite;
             }
             
             @keyframes pulse {
                 0% {
                     transform: scale(1);
                 }
                 50% {
                     transform: scale(1.05);
                 }
                 100% {
                     transform: scale(1);
                 }
             }
             
             .bounce-in {
                 animation: bounceIn 0.8s ease-out;
             }
             
             @keyframes bounceIn {
                 0% {
                     opacity: 0;
                     transform: scale(0.3);
                 }
                 50% {
                     opacity: 1;
                     transform: scale(1.05);
                 }
                 70% {
                     transform: scale(0.9);
                 }
                 100% {
                     opacity: 1;
                     transform: scale(1);
                 }
             }
             
             /* Animaciones de hover mejoradas */
             .hover-lift {
                 transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
             }
             
             .hover-lift:hover {
                 transform: translateY(-8px) scale(1.02);
                 box-shadow: 0 20px 40px rgba(0,0,0,0.1);
             }
             
             .hover-glow {
                 transition: all 0.3s ease;
             }
             
             .hover-glow:hover {
                 box-shadow: 0 0 20px rgba(13, 110, 253, 0.3);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar">
                    <div class="p-3">
                        <div class="d-flex align-items-center mb-4">
                            <img src="/images/areplay_logo.png" alt="Logo" width="40" height="40" class="rounded-circle me-3">
                            <div>
                                <h5 class="mb-0 text-white fw-bold">AREPLAY</h5>
                                <small class="text-white-50">Sistema de Ventas</small>
                            </div>
                        </div>
                        
                        <nav class="nav flex-column">
                            @auth
                                @if(auth()->user()->hasPermission('view_dashboard'))
                                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                                    </a>
                                @endif
                                
                                @if(auth()->user()->hasPermission('view_products'))
                                    <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                                        <i class="fas fa-box me-2"></i> Productos
                                    </a>
                                @endif
                                
                                @if(auth()->user()->hasPermission('view_products') || auth()->user()->canAccessSensitiveData())
                                    <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                                        <i class="fas fa-tags me-2"></i> Categorías
                                    </a>
                                @endif
                                
                                @if(auth()->user()->hasPermission('view_customers'))
                                    <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">
                                        <i class="fas fa-users me-2"></i> Clientes
                                    </a>
                                @endif
                                
                                @if(auth()->user()->hasPermission('create_sales'))
                                    <a class="nav-link {{ request()->routeIs('cart.*') ? 'active' : '' }}" href="{{ route('cart.index') }}">
                                        <i class="fas fa-shopping-cart me-2"></i> Carrito
                                        @if(session('cart'))
                                            <span class="badge bg-danger ms-2">{{ count(session('cart')) }}</span>
                                        @endif
                                    </a>
                                @endif
                                
                                   @if(auth()->user()->hasPermission('view_reports'))
                                       <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                                           <i class="fas fa-chart-bar me-2"></i> Reportes
                                       </a>
                                   @endif
                                   
                                   @if(auth()->user()->hasPermission('view_sales'))
                                       <a class="nav-link {{ request()->routeIs('calendar.*') ? 'active' : '' }}" href="{{ route('calendar.index') }}">
                                           <i class="fas fa-calendar-alt me-2"></i> Calendario
                                       </a>
                                   @endif
                                
                                @if(auth()->user()->hasPermission('view_invoices'))
                                    <a class="nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}" href="{{ route('invoices.index') }}">
                                        <i class="fas fa-file-invoice me-2"></i> Facturas
                                    </a>
                                @endif
                                
                                   @if(auth()->user()->hasPermission('view_cash_closures'))
                                       <a class="nav-link {{ request()->routeIs('cash-closures.*') ? 'active' : '' }}" href="{{ route('cash-closures.index') }}">
                                           <i class="fas fa-cash-register me-2"></i> Cierre de Caja
                                       </a>
                                   @endif
                                   
                                   @if(auth()->user()->canAccessSensitiveData())
                                       <a class="nav-link {{ request()->routeIs('backups.*') ? 'active' : '' }}" href="{{ route('backups.index') }}">
                                           <i class="fas fa-database me-2"></i> Copias de Seguridad
                                       </a>
                                   @endif
                                   
                                   @if(auth()->user()->canAccessSensitiveData())
                                       <a class="nav-link {{ request()->routeIs('system-update.*') ? 'active' : '' }}" href="{{ route('system-update.index') }}">
                                           <i class="fas fa-sync-alt me-2"></i> Actualizar Sistema
                                       </a>
                                   @endif
                                   
                                   @if(auth()->user()->hasPermission('manage_users'))
                                       <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                           <i class="fas fa-users-cog me-2"></i> Usuarios
                                       </a>
                                   @endif
                            @else
                                <a class="nav-link" href="{{ route('login') }}">
                                    <i class="fas fa-sign-in-alt me-2"></i> Iniciar Sesión
                                </a>
                            @endauth
                        </nav>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content">
                    <!-- Top Bar -->
                    <div class="bg-white shadow-sm border-bottom p-3" style="background-color: var(--card-bg) !important; border-bottom-color: var(--border-color) !important;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-0">@yield('page-title', 'Dashboard')</h4>
                                <small class="text-muted">@yield('page-description', 'Bienvenido al sistema de ventas')</small>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <!-- Toggle Modo Oscuro/Claro -->
                                <button type="button" 
                                        class="theme-toggle" 
                                        id="themeToggle" 
                                        title="Cambiar tema"
                                        aria-label="Cambiar tema">
                                    <i class="fas fa-sun"></i>
                                    <i class="fas fa-moon"></i>
                                </button>
                                
                                <!-- Búsqueda Global -->
                                <div class="dropdown position-relative">
                                    <input type="text" 
                                           class="form-control form-control-sm" 
                                           id="globalSearch"
                                           placeholder="Buscar productos, clientes..." 
                                           style="width: 250px;"
                                           autocomplete="off">
                                    <div class="dropdown-menu w-100 mt-1" id="searchResults" style="max-height: 400px; overflow-y: auto; display: none; position: absolute; top: 100%; left: 0; z-index: 1000;">
                                        <div class="text-center p-3 text-muted">
                                            <small>Escribe para buscar...</small>
                                        </div>
                                    </div>
                                </div>
                                @auth
                                    <div class="dropdown">
                                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="notificationsBtn">
                                            <i class="fas fa-bell me-1"></i> Notificaciones
                                            <span class="badge bg-secondary ms-1" id="notification-count">0</span>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" style="min-width: 320px;">
                                            <li class="dropdown-header d-flex justify-content-between align-items-center">
                                                <span>Notificaciones</span>
                                                <button class="btn btn-sm btn-outline-secondary" onclick="markAllAsRead()">
                                                    <i class="fas fa-check-double"></i>
                                                </button>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <div id="notificationsList"></div>
                                            <li><hr class="dropdown-divider"></li>
                                            <li class="text-center">
                                                <a href="#" class="dropdown-item text-primary">
                                                    <i class="fas fa-eye me-1"></i> Ver todas las notificaciones
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                    
                                    <div class="dropdown" id="userDropdown">
                                        <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" onclick="toggleUserDropdown()">
                                            <i class="fas fa-user me-1"></i> {{ auth()->user()->name }}
                                            <span class="badge bg-info ms-1">{{ auth()->user()->role->display_name ?? 'Sin Rol' }}</span>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" id="userDropdownMenu" style="display: none;">
                                            <li class="dropdown-header">
                                                <div class="text-center">
                                                    <div class="bg-primary bg-gradient rounded-circle p-2 d-inline-block mb-2">
                                                        <i class="fas fa-user text-white"></i>
                                                    </div>
                                                    <div class="fw-bold">{{ auth()->user()->name }}</div>
                                                    <small class="text-muted">{{ auth()->user()->email }}</small>
                                                </div>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Mi Perfil</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Configuración</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-history me-2"></i> Actividad Reciente</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a href="#" class="dropdown-item text-danger" onclick="confirmLogout()">
                                                    <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-sign-in-alt me-1"></i> Iniciar Sesión
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                    
                    <!-- Page Content -->
                    <div class="p-4">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
        </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
         // Auto-hide alerts
         setTimeout(function() {
             const alerts = document.querySelectorAll('.alert');
             alerts.forEach(function(alert) {
                 const bsAlert = new bootstrap.Alert(alert);
                 bsAlert.close();
             });
         }, 5000);
         
         // Add active class to current page
         document.addEventListener('DOMContentLoaded', function() {
             const currentPath = window.location.pathname;
             const navLinks = document.querySelectorAll('.nav-link');
             
             navLinks.forEach(function(link) {
                 if (link.getAttribute('href') === currentPath) {
                     link.classList.add('active');
                 }
             });
         });
         
         // Notificaciones dinámicas
         async function fetchNotifications() {
             try {
                 const res = await fetch('{{ route('notifications.index') }}');
                 const items = await res.json();
                 const list = document.getElementById('notificationsList');
                 list.innerHTML = '';
                 let unread = 0;
                 items.forEach(n => {
                     const isUnread = !n.read_at;
                     if (isUnread) unread++;
                     const iconClass = n.type === 'sale' ? 'fa-shopping-cart' : (n.type === 'product' ? 'fa-box' : 'fa-info-circle');
                     const color = n.type === 'sale' ? 'success' : (n.type === 'product' ? 'primary' : 'secondary');
                     const el = document.createElement('a');
                     el.className = 'dropdown-item notification-item';
                     el.innerHTML = `
                        <div class="d-flex align-items-start">
                          <div class="bg-${color} bg-gradient rounded-circle p-1 me-2">
                            <i class="fas ${iconClass} text-white" style="font-size: 0.8rem;"></i>
                          </div>
                          <div class="flex-grow-1">
                            <div class="fw-semibold">${n.title}</div>
                            <small class="text-muted">${n.body ?? ''}</small>
                            <div class="text-muted small">${new Date(n.created_at).toLocaleString()}</div>
                          </div>
                          ${isUnread?'<span class="badge bg-danger notification-dot">•</span>':''}
                        </div>`;
                     list.appendChild(el);
                 });
                 const countEl = document.getElementById('notification-count');
                 countEl.textContent = unread;
                 countEl.classList.toggle('bg-danger', unread>0);
                 countEl.classList.toggle('bg-secondary', unread===0);
             } catch(e) { console.error(e); }
         }
         async function markAllAsRead() {
             await fetch('{{ route('notifications.markAllRead') }}', {method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}});
             fetchNotifications();
         }
         document.getElementById('notificationsBtn')?.addEventListener('click', fetchNotifications);
         fetchNotifications();
         
         // Initialize dropdowns manually
         document.addEventListener('DOMContentLoaded', function() {
             // Initialize all dropdowns
             const dropdownToggleList = [].slice.call(document.querySelectorAll('[data-bs-toggle="dropdown"]'));
             dropdownToggleList.map(function (dropdownToggleEl) {
                 return new bootstrap.Dropdown(dropdownToggleEl);
             });
         });
         
         // Custom dropdown toggle function
         function toggleUserDropdown() {
             const menu = document.getElementById('userDropdownMenu');
             if (menu.style.display === 'none' || menu.style.display === '') {
                 menu.style.display = 'block';
                 menu.style.position = 'absolute';
                 menu.style.top = '100%';
                 menu.style.right = '0';
                 menu.style.zIndex = '1000';
                 menu.style.minWidth = '200px';
                 menu.style.backgroundColor = 'white';
                 menu.style.border = '1px solid #dee2e6';
                 menu.style.borderRadius = '0.5rem';
                 menu.style.boxShadow = '0 0.5rem 1rem rgba(0, 0, 0, 0.15)';
             } else {
                 menu.style.display = 'none';
             }
         }
         
         // Close dropdown when clicking outside
         document.addEventListener('click', function(event) {
             const dropdown = document.getElementById('userDropdown');
             const menu = document.getElementById('userDropdownMenu');
             if (dropdown && menu && !dropdown.contains(event.target)) {
                 menu.style.display = 'none';
             }
         });
         
         // Sistema de tema oscuro/claro
         (function() {
             // Cargar tema guardado al iniciar
             const savedTheme = localStorage.getItem('theme') || 'light';
             const html = document.documentElement;
             html.setAttribute('data-theme', savedTheme);
             
             // Actualizar toggle
             const themeToggle = document.getElementById('themeToggle');
             if (themeToggle) {
                 if (savedTheme === 'dark') {
                     themeToggle.classList.add('active');
                 }
                 
                 // Toggle al hacer click
                 themeToggle.addEventListener('click', function() {
                     const currentTheme = html.getAttribute('data-theme');
                     const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                     
                     html.setAttribute('data-theme', newTheme);
                     localStorage.setItem('theme', newTheme);
                     
                     if (newTheme === 'dark') {
                         themeToggle.classList.add('active');
                     } else {
                         themeToggle.classList.remove('active');
                     }
                 });
             }
         })();
         
         // Función para logout
         function confirmLogout() {
             if (confirm('¿Estás seguro de que quieres cerrar sesión?')) {
                 // Crear formulario dinámicamente
                 const form = document.createElement('form');
                 form.method = 'POST';
                 form.action = '{{ route("logout") }}';
                 
                 const csrfToken = document.createElement('input');
                 csrfToken.type = 'hidden';
                 csrfToken.name = '_token';
                 csrfToken.value = '{{ csrf_token() }}';
                 
                 form.appendChild(csrfToken);
                 document.body.appendChild(form);
                 form.submit();
             }
         }
         
         // Búsqueda global
         let searchTimeout;
         const globalSearchInput = document.getElementById('globalSearch');
         const searchResults = document.getElementById('searchResults');
         
         if (globalSearchInput && searchResults) {
             globalSearchInput.addEventListener('input', function() {
                 clearTimeout(searchTimeout);
                 const query = this.value.trim();
                 
                 if (query.length < 2) {
                     searchResults.innerHTML = '<div class="text-center p-3 text-muted"><small>Escribe al menos 2 caracteres...</small></div>';
                     searchResults.style.display = 'none';
                     return;
                 }
                 
                 searchTimeout = setTimeout(() => {
                     fetch(`{{ route('search.global') }}?q=${encodeURIComponent(query)}`)
                         .then(response => response.json())
                         .then(data => {
                             let html = '';
                             
                            if (data.products && data.products.length > 0) {
                                html += '<div class="dropdown-header"><i class="fas fa-box me-1"></i> Productos</div>';
                                data.products.forEach(item => {
                                    const priceFormatted = new Intl.NumberFormat('es-PY', {
                                        style: 'currency',
                                        currency: 'PYG',
                                        minimumFractionDigits: 0,
                                        maximumFractionDigits: 0
                                    }).format(item.price).replace('PYG', 'Gs');
                                    
                                    html += `<a href="${item.url}" class="dropdown-item">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <div class="fw-semibold">${item.name}</div>
                                                <small class="text-muted">${item.category ? item.category : 'Sin categoría'} | Stock: ${item.stock}</small>
                                            </div>
                                            <span class="text-success">${priceFormatted}</span>
                                        </div>
                                    </a>`;
                                });
                            }
                             
                             if (data.customers && data.customers.length > 0) {
                                 html += '<div class="dropdown-divider"></div>';
                                 html += '<div class="dropdown-header"><i class="fas fa-users me-1"></i> Clientes</div>';
                                 data.customers.forEach(item => {
                                     html += `<a href="${item.url}" class="dropdown-item">
                                         <div class="fw-semibold">${item.name}</div>
                                         <small class="text-muted">${item.email || ''}</small>
                                     </a>`;
                                 });
                             }
                             
                             if (html === '') {
                                 html = '<div class="text-center p-3 text-muted"><small>No se encontraron resultados</small></div>';
                             }
                             
                             searchResults.innerHTML = html;
                             searchResults.style.display = 'block';
                         })
                         .catch(error => {
                             console.error('Error en búsqueda:', error);
                         });
                 }, 300);
             });
             
             // Ocultar resultados al hacer click fuera
             document.addEventListener('click', function(e) {
                 if (!globalSearchInput.contains(e.target) && !searchResults.contains(e.target)) {
                     searchResults.style.display = 'none';
                 }
             });
             
             // Atajo de teclado Ctrl+K para buscar
             document.addEventListener('keydown', function(e) {
                 if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                     e.preventDefault();
                     globalSearchInput.focus();
                 }
             });
         }
         
         // Animaciones adicionales
         document.addEventListener('DOMContentLoaded', function() {
             // Animación de entrada para las cards
             const cards = document.querySelectorAll('.card');
             cards.forEach((card, index) => {
                 card.style.opacity = '0';
                 card.style.transform = 'translateY(20px)';
                 
                 setTimeout(() => {
                     card.style.transition = 'all 0.6s ease';
                     card.style.opacity = '1';
                     card.style.transform = 'translateY(0)';
                 }, index * 100);
             });
             
             // Animación de hover mejorada para botones
             const buttons = document.querySelectorAll('.btn');
             buttons.forEach(button => {
                 button.addEventListener('mouseenter', function() {
                     this.style.transform = 'translateY(-2px) scale(1.02)';
                     this.style.transition = 'all 0.3s ease';
                 });
                 
                 button.addEventListener('mouseleave', function() {
                     this.style.transform = 'translateY(0) scale(1)';
                 });
             });
             
             // Animación de hover para las cards
             const cardElements = document.querySelectorAll('.card');
             cardElements.forEach(card => {
                 card.addEventListener('mouseenter', function() {
                     this.style.transform = 'translateY(-5px) scale(1.02)';
                     this.style.transition = 'all 0.3s ease';
                     this.style.boxShadow = '0 10px 30px rgba(0,0,0,0.15)';
                 });
                 
                 card.addEventListener('mouseleave', function() {
                     this.style.transform = 'translateY(0) scale(1)';
                     this.style.boxShadow = '0 0.125rem 0.25rem rgba(0, 0, 0, 0.075)';
                 });
             });
         });
    </script>
    
    @yield('scripts')
</body>
</html>
