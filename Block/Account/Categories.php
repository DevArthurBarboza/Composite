<?php

namespace Arthur\Composite\Block\Account;

use Magento\Framework\View\Element\Template;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory;
use Arthur\Composite\Model\Category\CategoryComposite;
use Arthur\Composite\Model\Category\CategoryLeaf;

class Categories extends Template
{
    private $categoryCollectionFactory;

    public function __construct(
        Template\Context $context,
        CollectionFactory $categoryCollectionFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->categoryCollectionFactory = $categoryCollectionFactory;
    }

    public function getTreeHtml()
    {
        $collection = $this->categoryCollectionFactory->create()
            ->addAttributeToSelect('name')
            ->addAttributeToFilter('level', ['gt' => 1])
            ->setOrder('level', 'ASC');

        $nodes = [];
        $root = new CategoryComposite(0, 'Categorias');

        foreach ($collection as $category) {
            $nodes[$category->getId()] = $category->getChildrenCount()
                ? new CategoryComposite($category->getId(), $category->getName())
                : new CategoryLeaf($category->getId(), $category->getName());
        }

        foreach ($collection as $category) {
            $parentId = $category->getParentId();
            if (isset($nodes[$parentId])) {
                $nodes[$parentId]->add($nodes[$category->getId()]);
            } else {
                $root->add($nodes[$category->getId()]);
            }
        }

        return '<ul>' . $root->render() . '</ul>';
    }
}
