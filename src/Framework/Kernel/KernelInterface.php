<?php
namespace Framework\Kernel;

interface KernelInterface
{
    public function handle(array $get, array $post): string;
}