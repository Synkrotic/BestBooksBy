<?php

require_once __DIR__ . '/../src/App/HelloKernel.php';

$kernel = new App\HelloKernel();
echo $kernel->handle($_GET, $_POST);