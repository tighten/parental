<?php

namespace Parental\Tests\Models\Factories;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Parental\HasChildren;

class User extends Model
{
    use HasChildren;
    use HasFactory;

    protected $table = 'factory_users';

    protected $fillable = ['type'];

    protected $childTypes = [
        'admin' => Admin::class,
    ];
}
