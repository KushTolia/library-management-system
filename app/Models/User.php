<?php

namespace App\Models;

// Laravel Core & Authentication
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Laravel Sanctum for API Authentication
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements CanResetPassword
{
    use HasApiTokens, HasFactory, Notifiable, \Illuminate\Auth\Passwords\CanResetPassword;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'role_id',
        'name',
        'email',
        'phone_number',
        'address',
        'can_borrow',
        'state',
        'city',
        'password',
        'otp',
        'otp_expires_at',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     * This prevents sensitive data from being exposed in API responses.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'otp',
        'otp_expires_at',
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
            'otp_expires_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Scope a query to only include librarians.
     */
    public function scopeLibrarians(Builder $query): void
    {
        $query->where('role_id', 2);
    }

    /**
     * Scope a query to only include members.
     */
    public function scopeMembers(Builder $query): void
    {
        $query->where('role_id', 3);
    }

    /**
     * Get the borrowing records for the user (as a member).
     */
    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'user_id');
    }

    /**
     * Get the borrowing records issued by the user (as a librarian).
     */
    public function issues(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'issued_by');
    }
}