<?php

namespace App\Core\Events;

abstract class ModuleEvent
{
    public $data;
    public $source;

    public function __construct($data, $source = null)
    {
        $this->data = $data;
        $this->source = $source;
    }
}
