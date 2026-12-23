<?php

namespace Parental;

trait HasChildrenFactory
{
    /**
     * @var class-string|null
     */
    protected $childModel;

    /**
     * Build the given child model instead of the parent, with its type filled in.
     *
     * @param  class-string  $childModel
     */
    public function forChild(string $childModel): static
    {
        $factory = $this->newInstance();
        $factory->childModel = $childModel;

        $model = new $childModel;

        return $factory->state([
            $model->getInheritanceColumn() => $model->classToAlias($childModel),
        ]);
    }

    public function modelName()
    {
        return $this->childModel ?? parent::modelName();
    }

    protected function newInstance(array $arguments = [])
    {
        $factory = parent::newInstance($arguments);
        $factory->childModel = $this->childModel;

        return $factory;
    }
}
