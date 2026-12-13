<?php

namespace Dashifen\Transformer;

abstract class AbstractTransformer implements TransformerInterface
{
  /**
   * Returns true if this object can transform data identified by the field
   *
   * @param string $field
   *
   * @return bool
   */
  public function canTransform(string $field): bool
  {
    return method_exists($this, $this->getTransformationMethod($field));
  }
  
  /**
   * Returns the name of a method in this class that is used to validate
   * information labeled by $field.
   *
   * @param string $field
   *
   * @return string
   */
  abstract protected function getTransformationMethod(string $field): string;
  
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
  public function transform(string $field, mixed $value, bool $wholeArray = false): mixed
  {
    if (!$this->canTransform($field)) {
      return $value;
    }
    
    // if we're still here, then we can transform this value.  we get the
    // transformation method.  then, if $value is an array, and we don't want
    // to transform it holistically, we map the transformation across each item
    // within it.  otherwise, either $value isn't an array or it is, but we
    // want to transform it holistically, and in either of those cases, we
    // can call the transformation method directly.
    
    $transformation = $this->getTransformationMethod($field);
    
    return is_array($value) && !$wholeArray
      ? array_map([$this, $transformation], $value)
      : $this->$transformation($value);
  }
}
