<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShoppingList extends Model
{
    use HasFactory;

    protected $table = 'lists';

    protected $fillable = [
        'name',
        'owner_id',
        'color',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'list_user', 'list_id', 'user_id')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(ListInvitation::class, 'list_id');
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class, 'list_id')->orderBy('position');
    }

    public function tags(): HasMany
    {
        return $this->hasMany(Tag::class, 'list_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'list_id');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class, 'list_id')->latest();
    }
}
