<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    // HasApiTokens: permite crear/invalidar tokens Sanctum (createToken, currentAccessToken)
    // HasFactory:   permite usar User::factory() en tests y seeders
    // Notifiable:   permite enviar notificaciones por email u otros canales
    use HasApiTokens, HasFactory, Notifiable;

    // Campos que se pueden asignar en masa (User::create([...]))
    // 'rol' no está aquí intencionalmente: el rol solo lo asigna un admin directamente en BD
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    // Campos excluidos de la serialización JSON (nunca llegan al frontend)
    protected $hidden = [
        'password',       // nunca exponemos el hash
        'remember_token', // token de "recordarme" de las sesiones web
    ];

    protected $casts = [
        'email_verified_at' => 'datetime', // convierte el string de BD a objeto Carbon
        'password'          => 'hashed',   // Laravel hashea automáticamente al asignar este campo
    ];
}
