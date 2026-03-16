<?php

namespace App;

require_once __DIR__ . '/../Framework/Kernel/KernelInterface.php';

use Framework\Kernel\KernelInterface;

class HelloKernel implements KernelInterface
{
    public function handle(array $get, array $post): string
    {
        return "Hello, {$get['name']}!";
    }
}