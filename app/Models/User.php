<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'role', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLES = [
        'sekretaris' => 'Sekretaris (Admin)',
        'bidang_sosial' => 'Bidang Sosial (Amil)',
        'ketua' => 'Ketua',
        'bendahara' => 'Bendahara',
    ];

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role ?? 'sekretaris', $roles, true);
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role ?? 'sekretaris'] ?? 'Pengurus';
    }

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
        ];
    }
}
