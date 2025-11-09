<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'display_name',
        'description',
        'category',
        'is_sensitive'
    ];

    protected $casts = [
        'is_sensitive' => 'boolean'
    ];

    // Permisos predefinidos del sistema
    public static function getDefaultPermissions()
    {
        return [
            // Dashboard
            [
                'name' => 'view_dashboard',
                'display_name' => 'Ver Dashboard',
                'description' => 'Acceso al panel principal',
                'category' => 'dashboard',
                'is_sensitive' => false
            ],
            
            // Productos
            [
                'name' => 'view_products',
                'display_name' => 'Ver Productos',
                'description' => 'Ver lista de productos',
                'category' => 'products',
                'is_sensitive' => false
            ],
            [
                'name' => 'create_products',
                'display_name' => 'Crear Productos',
                'description' => 'Agregar nuevos productos',
                'category' => 'products',
                'is_sensitive' => true
            ],
            [
                'name' => 'edit_products',
                'display_name' => 'Editar Productos',
                'description' => 'Modificar productos existentes',
                'category' => 'products',
                'is_sensitive' => true
            ],
            [
                'name' => 'delete_products',
                'display_name' => 'Eliminar Productos',
                'description' => 'Eliminar productos del sistema',
                'category' => 'products',
                'is_sensitive' => true
            ],
            
            // Clientes
            [
                'name' => 'view_customers',
                'display_name' => 'Ver Clientes',
                'description' => 'Ver lista de clientes',
                'category' => 'customers',
                'is_sensitive' => false
            ],
            [
                'name' => 'create_customers',
                'display_name' => 'Crear Clientes',
                'description' => 'Agregar nuevos clientes',
                'category' => 'customers',
                'is_sensitive' => false
            ],
            [
                'name' => 'edit_customers',
                'display_name' => 'Editar Clientes',
                'description' => 'Modificar información de clientes',
                'category' => 'customers',
                'is_sensitive' => false
            ],
            [
                'name' => 'delete_customers',
                'display_name' => 'Eliminar Clientes',
                'description' => 'Eliminar clientes del sistema',
                'category' => 'customers',
                'is_sensitive' => true
            ],
            
            // Ventas
            [
                'name' => 'view_sales',
                'display_name' => 'Ver Ventas',
                'description' => 'Ver historial de ventas',
                'category' => 'sales',
                'is_sensitive' => false
            ],
            [
                'name' => 'create_sales',
                'display_name' => 'Crear Ventas',
                'description' => 'Realizar nuevas ventas',
                'category' => 'sales',
                'is_sensitive' => false
            ],
            
            // Reportes
            [
                'name' => 'view_reports',
                'display_name' => 'Ver Reportes',
                'description' => 'Acceso a reportes y estadísticas',
                'category' => 'reports',
                'is_sensitive' => true
            ],
            
            // Información Sensible
            [
                'name' => 'view_sensitive_data',
                'display_name' => 'Ver Información Sensible',
                'description' => 'Acceso a precios de compra, ganancias y datos financieros',
                'category' => 'sensitive',
                'is_sensitive' => true
            ],
            
            // Gestión de Usuarios
            [
                'name' => 'manage_users',
                'display_name' => 'Gestionar Usuarios',
                'description' => 'Crear, editar y eliminar usuarios',
                'category' => 'users',
                'is_sensitive' => true
            ],
            [
                'name' => 'manage_roles',
                'display_name' => 'Gestionar Roles',
                'description' => 'Crear y modificar roles de usuario',
                'category' => 'users',
                'is_sensitive' => true
            ],
            
            // Facturas
            [
                'name' => 'view_invoices',
                'display_name' => 'Ver Facturas',
                'description' => 'Ver y generar facturas',
                'category' => 'invoices',
                'is_sensitive' => false
            ],
            [
                'name' => 'create_invoices',
                'display_name' => 'Crear Facturas',
                'description' => 'Generar nuevas facturas',
                'category' => 'invoices',
                'is_sensitive' => false
            ],
            
            // Cierre de Caja
            [
                'name' => 'view_cash_closures',
                'display_name' => 'Ver Cierre de Caja',
                'description' => 'Ver el módulo de cierre de caja',
                'category' => 'cash_closure',
                'is_sensitive' => false
            ],
            [
                'name' => 'create_cash_closures',
                'display_name' => 'Crear Cierre de Caja',
                'description' => 'Crear nuevos cierres de caja',
                'category' => 'cash_closure',
                'is_sensitive' => false
            ],
            [
                'name' => 'close_cash_closures',
                'display_name' => 'Cerrar Caja',
                'description' => 'Cerrar cierres de caja',
                'category' => 'cash_closure',
                'is_sensitive' => false
            ]
        ];
    }
}