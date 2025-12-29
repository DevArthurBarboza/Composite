<?php

namespace Arthur\Composite\Model\Category;

class CategoryLeaf extends CategoryComponent
{
    public function render()
    {
        return '<li>' . $this->name . '</li>';
    }
}
