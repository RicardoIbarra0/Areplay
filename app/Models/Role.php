<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'display_name',
        'description',
        'permissions',
        'is_active'
    ];

    protected $casts = [
        'permissions' => 'array',
        'is_active' => 'boolean'
    ];

    // Relación con usuarios
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Verificar si el rol tiene un permiso específico
    public function hasPermission($permission)
    {
        return in_array($permission, $this->permissions ?? []);
    }

    // Verificar si el rol puede acceder a información sensible
    public function canAccessSensitiveData()
    {
        return $this->hasPermission('view_sensitive_data');
    }

    // Roles predefinidos
    public static function getDefaultRoles()
    {
        return [
            [
                'name' => 'admin',
                'display_name' => 'Administrador',
                'description' => 'Acceso completo al sistema',
                'permissions' => [
                    'view_dashboard',
                    'view_products',
                    'create_products',
                    'edit_products',
                    'delete_products',
                    'view_customers',
                    'create_customers',
                    'edit_customers',
                    'delete_customers',
                    'view_sales',
                    'create_sales',
                    'view_reports',
                    'view_sensitive_data',
                    'manage_users',
                    'manage_roles',
                    'view_invoices',
                    'create_invoices',
                    'view_cash_closures',
                    'create_cash_closures',
                    'close_cash_closures'
                ],
                'is_active' => true
            ],
            [
                'name' => 'employee',
                'display_name' => 'Empleado',
                'description' => 'Acceso limitado para empleados',
                'permissions' => [
                    'view_dashboard',
                    'view_products',
                    'view_customers',
                    'create_customers',
                    'view_sales',
                    'create_sales',
                    'view_invoices',
                    'view_cash_closures',
                    'create_cash_closures',
                    'close_cash_closures'
                ],
                'is_active' => true
            ],
            [
                'name' => 'cashier',
                'display_name' => 'Cajero',
                'description' => 'Solo acceso a ventas y clientes',
                'permissions' => [
                    'view_products',
                    'view_customers',
                    'create_customers',
                    'view_sales',
                    'create_sales',
                    'view_cash_closures',
                    'create_cash_closures',
                    'close_cash_closures'
                ],
                'is_active' => true
            ]
        ];
    }
}