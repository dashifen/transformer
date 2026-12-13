<?php

namespace Dashifen\Transformer\Storage;

interface StorageTransformerInterface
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
  public function canTransform(string $field, bool $forStorage = true): bool;
  
  /**
   * This is a convenience method that calls canTransform using the default
   * true value for the $forStorage parameter.
   *
   * @param string $field
   *
   * @return bool
   */
  public function canTransformForStorage(string $field): bool;
  
  /**
   * This is a convenience method that calls canTransform passing a false value
   * for the $forStorage argument.
   *
   * @param string $field
   *
   * @return bool
   */
  public function canTransformFromStorage(string $field): bool;
  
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
  public function transform(string $field, mixed $value, bool $forStorage = true, bool $wholeArray = false): mixed;
  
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
  public function transformForStorage(string $field, mixed $value, bool $wholeArray = false): mixed;
  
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
  public function transformFromStorage(string $field, mixed $value, bool $wholeArray = false): mixed;
}
