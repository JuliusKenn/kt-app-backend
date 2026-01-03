<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Person extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_tree_id',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'date_of_death',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'date_of_death' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function familyTree(): BelongsTo
    {
        return $this->belongsTo(FamilyTree::class);
    }

    public function relationships(): HasMany
    {
        return $this->hasMany(Relationship::class, 'person_id');
    }

    public function relatedRelationships(): HasMany
    {
        return $this->hasMany(Relationship::class, 'related_person_id');
    }
}

