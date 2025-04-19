<?php

namespace ZarinPal\Sdk\Endpoint;

trait Fillable
{
    /**
     * Constructor to optionally fill the object with given data.
     *
     * @param array<string, string>|null $inputs
     */
    public function __construct(?array $inputs = null)
    {
        if ($inputs !== null) {
            $this->fill($inputs);
        }
    }

    /**
     * Fill object properties using associative array data.
     *
     * @param array<string, string> $inputs
     * @return self
     */
    final public function fill(array $inputs): self
    {
        foreach ($inputs as $key => $input) {
            if ($this->__isset($key)) {
                $this->{$key} = $input;
            }
        }

        return $this;
    }

    /**
     * Determine if a property exists in the object.
     *
     * @param string $name
     * @return bool
     */
    final public function __isset(string $name): bool
    {
        return property_exists($this, $name);
    }

    /**
     * Magic method to retrieve property value.
     *
     * @param string $name
     * @return string
     */
    final public function __get(string $name): string
    {
        return $this->{$name};
    }

    /**
     * Magic method to set property value.
     *
     * @param string $name
     * @param string $value
     */
    final public function __set(string $name, string $value): void
    {
        $this->{$name} = $value;
    }
}
