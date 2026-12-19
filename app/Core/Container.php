<?php

declare(strict_types=1);

namespace App\Core;

use ReflectionClass;
use RuntimeException;

final class Container
{
    private array $bindings = [];
    private array $instances = [];

    public function instance(string $id, object $instance): void
    {
        $this->instances[$id] = $instance;
    }

    public function set(string $id, callable $factory): void
    {
        $this->bindings[$id] = $factory;
    }

    public function get(string $id): mixed
    {
        if (isset($this->instances[$id])) {
            return $this->instances[$id];
        }

        if (isset($this->bindings[$id])) {
            $resolved = ($this->bindings[$id])($this);
            if (is_object($resolved)) {
                $this->instances[$id] = $resolved;
            }
            return $resolved;
        }

        return $this->resolve($id);
    }

    public function resolve(string $class): object
    {
        if (isset($this->instances[$class])) {
            return $this->instances[$class];
        }

        if (isset($this->bindings[$class])) {
            return $this->get($class);
        }

        if (!class_exists($class)) {
            throw new RuntimeException("Impossible de résoudre la classe {$class}.");
        }

        $reflection = new ReflectionClass($class);
        $constructor = $reflection->getConstructor();

        if ($constructor === null) {
            $instance = $reflection->newInstance();
            $this->instances[$class] = $instance;
            return $instance;
        }

        $dependencies = [];

        foreach ($constructor->getParameters() as $parameter) {
            $type = $parameter->getType();

            if ($type !== null && !$type->isBuiltin()) {
                $dependencies[] = $this->get($type->getName());
                continue;
            }

            if ($parameter->isDefaultValueAvailable()) {
                $dependencies[] = $parameter->getDefaultValue();
                continue;
            }

            throw new RuntimeException("Dépendance impossible à résoudre pour {$class}.");
        }

        $instance = $reflection->newInstanceArgs($dependencies);
        $this->instances[$class] = $instance;
        return $instance;
    }
}
