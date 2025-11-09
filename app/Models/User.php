<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'is_active',
        'last_login_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    // Relación con el rol
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Verificar si el usuario tiene un permiso específico
    public function hasPermission($permission)
    {
        if (!$this->role) {
            return false;
        }
        
        return $this->role->hasPermission($permission);
    }

    // Verificar si el usuario puede acceder a información sensible
    public function canAccessSensitiveData()
    {
        return $this->hasPermission('view_sensitive_data');
    }

    // Verificar si el usuario es administrador
    public function isAdmin()
    {
        return $this->role && $this->role->name === 'admin';
    }

    // Verificar si el usuario es empleado
    public function isEmployee()
    {
        return $this->role && $this->role->name === 'employee';
    }

    // Verificar si el usuario es cajero
    public function isCashier()
    {
        return $this->role && $this->role->name === 'cashier';
    }

    // Obtener todos los permisos del usuario
    public function getPermissions()
    {
        if (!$this->role) {
            return [];
        }
        
        return $this->role->permissions ?? [];
    }
}
