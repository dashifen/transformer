<?php

namespace Dashifen\Transformer\Storage;

abstract class AbstractStorageTransformer implements StorageTransformerInterface
{
  /**
   * Returns true if this object can transform data identified by the field
   * label based on the "direction" it's going, i.e. into or out of storage.
   *
   * @param string $field
   * @param bool   $forStorage
   *
   * @return bool
   */
  public function canTransform(string $field, bool $forStorage = true): bool
  {
    return method_exists($this, $this->getTransformationMethod($field, $forStorage));
  }
  
  /**
   * This is a convenience method that calls canTransform using the default
   * true value for the $forStorage parameter.
   *
   * @param string $field
   *
   * @return bool
   */
  public function canTransformForStorage(string $field): bool
  {
    return $this->canTransform($field);
  }
  
  /**
   * This is a convenience method that calls canTransform passing a false value
   * for the $forStorage argument.
   *
   * @param string $field
   *
   * @return bool
   */
  public function canTransformFromStorage(string $field): bool
  {
    return $this->canTransform($field, false);
  }
  
  /**
   * Returns the name of a method in this class that is used to validate
   * information labeled by $field.  The $forStorage flag may alter the name of
   * this method based on whether we're transforming our value so that it can
   * be stored or after it's been retrieved from storage.
   *
   * @param string $field
   * @param bool   $forStorage
   *
   * @return string
   */
  abstract protected function getTransformationMethod(string $field, bool $forStorage): string;
  
  /**
   * Passed the value through a transformation based on the field name.  This
   * transformation may be different based on whether we're transforming the
   * value for storage or retrieving it from storage.
   *
   * @param string $field
   * @param mixed  $value
   * @param bool   $forStorage
   * @param bool   $wholeArray
   *
   * @return mixed
   */
  public function transform(string $field, mixed $value, bool $forStorage = true, bool $wholeArray = false): mixed
  {
    if (!$this->canTransform($field, $forStorage)) {
      return $value;
    }
    
    // if we're still here, then we can get our transformation method.  then,
    // if $value is an array, and we do not want to treat it holistically, we
    // use array_map to transform each item stored within it.  otherwise, it's
    // either not an array or one we don't want to map, and we can call our
    // method directly.
    
    $transformation = $this->getTransformationMethod($field, $forStorage);
    
    return is_array($value) && !$wholeArray
      ? array_map([$this, $transformation], $value)
      : $this->$transformation($value);
  }
  
  /**
   * This is a convenience method that calls the transform() method passing a
   * set flag for the $forStorage argument.
   *
   * @param string $field
   * @param mixed  $value
   * @param bool   $wholeArray
   *
   * @return mixed
   */
  public function transformForStorage(string $field, mixed $value, bool $wholeArray = false): mixed
  {
    return $this->transform($field, $value, wholeArray: $wholeArray);
  }
  
  /**
   * This is a convenience method that calls the transform() method passing
   * an unset flag for the $forStorage argument.
   *
   * @param string $field
   * @param mixed  $value
   * @param bool   $wholeArray
   *
   * @return mixed
   */
  public function transformFromStorage(string $field, mixed $value, bool $wholeArray = false): mixed
  {
    return $this->transform($field, $value, false, $wholeArray);
  }
}
