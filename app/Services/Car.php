<?php 

namespace App\Services;

class Car
{
    public string $name;

    public function setName(string $n)
    {
        $this->name = $n;

        return $this;
    }

    public function getName()
    {
        return $this->name;
    }
}