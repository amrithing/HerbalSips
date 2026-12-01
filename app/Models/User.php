<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
    use HasFactory, Notifiable;
    protected $guarded = ['is_admin'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['password' => 'hashed', 'is_admin' => 'boolean']; }
    public function cartItems() { return $this->hasMany(CartItem::class); }
    public function wishlist() { return $this->hasMany(Wishlist::class); }
    public function orders() { return $this->hasMany(Order::class); }
}
