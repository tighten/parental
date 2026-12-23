<?php

namespace Parental;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

trait HasParentFactory
{
    use HasFactory;

    /**
     * Use the child's own factory if it has one, otherwise the parent's factory.
     */
    protected static function newFactory()
    {
        if (class_exists(Factory::resolveFactoryName(static::class))) {
            return null;
        }

        return get_parent_class(static::class)::factory()->forChild(static::class);
    }
}
