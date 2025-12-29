<?php

namespace Arthur\Composite\Model\Category;

abstract class CategoryComponent
{
    protected $id;
    protected $name;

    public function __construct($id, $name)
    {
        $this->id = $id;
        $this->name = $name;
    }

    abstract public function render();
    public function add(CategoryComponent $component) {}
}
