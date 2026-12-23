<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Parental\HasChildrenFactory;
use Parental\Tests\Models\Factories\User;

class UserFactory extends Factory
{
    use HasChildrenFactory;

    protected $model = User::class;

    public function definition()
    {
        return [];
    }
}
