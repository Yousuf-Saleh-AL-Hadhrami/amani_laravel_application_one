<?php 

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class MyCarFacade extends Facade
{
    public static function getFacadeAccessor()
    {
        return 'car';
    }
}