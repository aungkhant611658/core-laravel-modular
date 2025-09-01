<?php

namespace App\Core\Services;

use Illuminate\Support\Collection;

class EmptyRelation
{
    private $parent;

    public function __construct($parent)
    {
        $this->parent = $parent;
    }

    public function get(): Collection
    {
        return collect();
    }

    public function count(): int
    {
        return 0;
    }

    public function exists(): bool
    {
        return false;
    }

    public function first()
    {
        return null;
    }
}
