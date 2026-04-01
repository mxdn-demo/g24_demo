<?php

namespace App\Helper;

class ItemsHelper
{
    private $callback = null;

    public function __construct(protected $items, protected $pageIndex, protected $pageSize, protected $totalSize, protected $unreadTotal = null)
    {
    }

    /**
     * @return mixed
     */
    public function getItems()
    {
        if (!$this->callback) {
            return array_map(function ($item) {
                try {
                    return $item->__toJson();
                } catch (\Throwable $e) {
                }
                return [
                    'id' => $item->getId(),
                    'notify' => 'realize __toJson method in entity class'
                ];
            }, $this->items);
        } else {
            return array_map($this->callback, $this->items);
        }
    }

    /**
     * @return mixed
     */
    public function getRawItems()
    {
        return $this->items;
    }

    /**
     * @return mixed
     */
    public function getPageIndex()
    {
        return $this->pageIndex;
    }

    /**
     * @return mixed
     */
    public function getPageSize()
    {
        return $this->pageSize;
    }

    public function getTotalSize()
    {
        return $this->totalSize;
    }

    public function setCallback($callback)
    {
        $this->callback = $callback;
        return $this;
    }

    public function getUnreadTotal()
    {
        return $this->unreadTotal;
    }

}
