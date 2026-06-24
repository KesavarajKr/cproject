<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_ENGINEER = 'engineer';
    public const ROLE_CLIENT = 'client';

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'mobile_number',
        'is_active',
        'password',
        'aadhaar_card_number',
        'pan_number',
        'gst_number',
        'aadhaar_attachment',
        'gst_attachment',
        'company_name',
        'company_email',
        'company_phone',
        'company_address',
        'company_city',
        'company_state',
        'company_pincode',
        'designation',
        'alternate_mobile_number',
        'experience_years',
        'date_of_birth',
        'personal_address',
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
            'date_of_birth' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isEngineer(): bool
    {
        return $this->role === self::ROLE_ENGINEER;
    }

    public function isClient(): bool
    {
        return $this->role === self::ROLE_CLIENT;
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_SUPER_ADMIN => 'Super Admin',
            self::ROLE_CLIENT => 'Client',
            default => 'Engineer',
        };
    }

    public function canAccessSection(string $section): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if ($this->isEngineer()) {
            return in_array($section, ['clients', 'vendors', 'projects', 'leads', 'materials'], true);
        }

        if ($this->isClient()) {
            return $section === 'projects';
        }

        return false;
    }

    public function clientProjects(): HasMany
    {
        return $this->hasMany(Project::class, 'client_id');
    }

    public function vendors(): HasMany
    {
        return $this->hasMany(Vendor::class, 'engineer_id');
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class, 'engineer_id');
    }
}
