<?php
declare(strict_types=1);

namespace BlueGlobe\Base\Model;

use Magento\Framework\Serialize\SerializerInterface;

/**
 * JSON serializer (Magento's SerializerInterface) with a fallback for legacy
 * PHP-serialized strings. The fallback never instantiates objects.
 *
 * Requires Magento 2.4+ (Zend\Serializer is no longer shipped with Magento).
 */
class Serializer
{
    public function __construct(private readonly SerializerInterface $serializer)
    {
    }

    /**
     * @param mixed $value
     * @return string
     */
    public function serialize($value)
    {
        try {
            return (string)$this->serializer->serialize($value);
        } catch (\Exception $e) {
            return '{}';
        }
    }

    /**
     * @param string|null|false $value
     * @return mixed
     */
    public function unserialize($value)
    {
        if (false === $value || null === $value || '' === $value) {
            return false;
        }

        try {
            return $this->serializer->unserialize($value);
        } catch (\InvalidArgumentException $exception) {
            // Legacy PHP-serialized data: decode scalars/arrays only.
            return @unserialize((string)$value, ['allowed_classes' => false]);
        }
    }
}
