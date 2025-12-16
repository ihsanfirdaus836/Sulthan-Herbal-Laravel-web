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
        'username',
        'email',
        'password',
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
        ];
    }

    /**
     * RELASI: User memiliki satu cart
     */
    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    /**
     * RELASI: User memiliki banyak alamat
     */
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    /**
     * RELASI: User memiliki banyak order
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * RELASI: User memiliki banyak produk (sebagai seller)
     */
    public function products()
    {
        return $this->hasMany(Product::class, 'seller_id');
    }
}
