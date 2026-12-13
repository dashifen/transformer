<?php

namespace Dashifen\Transformer;

interface TransformerInterface
{
  /**
   * Returns true if this object can transform data identified by the field
   *
   * @param string $field
   *
   * @return bool
   */
  public function canTransform(string $field): bool;
  
  /**
   * Passed the value through a transformation based on the field name.  If
   * the value is an array and the $wholeArray flag is not set, we apply the
   * transformation to each member of the array; otherwise, we transform the
   * array holistically, e.g. when hydrating an object.
   *
   * @param string $field
   * @param mixed  $value
   * @param bool   $wholeArray
   *
   * @return mixed
   */
  public function transform(string $field, mixed $value, bool $wholeArray = false): mixed;
}
