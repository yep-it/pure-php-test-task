<?php
namespace App\Core;

use Exception;

class Container
{
    private array $services = [];
    private array $instances = [];

    public function set(string $class, callable $factory): void
    {
        $this->services[$class] = $factory;
        unset($this->instances[$class]);
    }

    /**
     * @throws Exception
     */
    public function get(string $class): mixed
    {
        if (isset($this->instances[$class])) {
            return $this->instances[$class];
        }

        if (!isset($this->services[$class])) {
            throw new Exception("Service not found: " . $class);
        }

        $this->instances[$class] = $this->services[$class]($this);
        return $this->instances[$class];
    }

    public function has(string $class): bool
    {
        return isset($this->services[$class]);
    }
}
