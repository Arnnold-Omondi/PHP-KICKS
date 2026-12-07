<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Eloquent Model representing a single shoe record in the `shoes` table.
 *
 * Eloquent translates object operations (like Shoe::all(), Shoe::create([...]),
 * $shoe->update([...]), and $shoe->delete()) into parameterized PDO queries.
 */
class Shoe extends Model
{
    use HasFactory;

    /**
     * Explicitly allow mass assignment ONLY for intended shoe columns.
     * Protects against unexpected request fields being written to the database.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'brand',
        'category',
        'size',
        'colorway',
        'price',
        'stock_quantity',
        'image_url',
        'is_featured',
    ];

    /**
     * Cast database columns to native PHP types when accessed on a Shoe instance.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'size' => 'decimal:1',
            'price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'is_featured' => 'boolean',
        ];
    }
}