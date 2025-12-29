<?php

namespace Arthur\Composite\Model\Category;

class CategoryComposite extends CategoryComponent
{
    private $children = [];

    public function add(CategoryComponent $component)
    {
        $this->children[] = $component;
    }

    public function render()
    {
        $html = '<li>' . $this->name . '<ul>';
        foreach ($this->children as $child) {
            $html .= $child->render();
        }
        $html .= '</ul></li>';
        return $html;
    }
}
