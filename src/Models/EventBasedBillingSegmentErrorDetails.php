<?php

declare(strict_types=1);

/*
 * AdvancedBilling
 *
 * This file was automatically generated for Maxio by APIMATIC v3.0 ( https://www.apimatic.io ).
 */

namespace AdvancedBillingLib\Models;

use AdvancedBillingLib\ApiHelper;
use stdClass;

class EventBasedBillingSegmentErrorDetails implements \JsonSerializable
{
    /**
     * @var array|null
     */
    private $segments;

    /**
     * @var string[]|null
     */
    private $pricePoint;

    /**
     * Returns Segments.
     * The key of the object would be a number (an index in the request array) where the error occurred. In
     * the value object, the key represents the field and the value is an array with error messages. In
     * most cases, this object would contain just one key.
     */
    public function getSegments(): ?array
    {
        return $this->segments;
    }

    /**
     * Sets Segments.
     * The key of the object would be a number (an index in the request array) where the error occurred. In
     * the value object, the key represents the field and the value is an array with error messages. In
     * most cases, this object would contain just one key.
     *
     * @maps segments
     */
    public function setSegments(?array $segments): void
    {
        $this->segments = $segments;
    }

    /**
     * Returns Price Point.
     *
     * @return string[]|null
     */
    public function getPricePoint(): ?array
    {
        return $this->pricePoint;
    }

    /**
     * Sets Price Point.
     *
     * @maps price_point
     *
     * @param string[]|null $pricePoint
     */
    public function setPricePoint(?array $pricePoint): void
    {
        $this->pricePoint = $pricePoint;
    }

    /**
     * Converts the EventBasedBillingSegmentErrorDetails object to a human-readable string representation.
     *
     * @return string The string representation of the EventBasedBillingSegmentErrorDetails object.
     */
    public function __toString(): string
    {
        return ApiHelper::stringify(
            'EventBasedBillingSegmentErrorDetails',
            [
                'segments' => $this->segments,
                'pricePoint' => $this->pricePoint,
                'additionalProperties' => $this->additionalProperties
            ]
        );
    }

    private $additionalProperties = [];

    /**
     * Add an additional property to this model.
     *
     * @param string $name Name of property.
     * @param mixed $value Value of property.
     */
    public function addAdditionalProperty(string $name, $value)
    {
        $this->additionalProperties[$name] = $value;
    }

    /**
     * Find an additional property by name in this model or false if property does not exist.
     *
     * @param string $name Name of property.
     *
     * @return mixed|false Value of the property.
     */
    public function findAdditionalProperty(string $name)
    {
        if (isset($this->additionalProperties[$name])) {
            return $this->additionalProperties[$name];
        }
        return false;
    }

    /**
     * Encode this object to JSON
     *
     * @param bool $asArrayWhenEmpty Whether to serialize this model as an array whenever no fields
     *        are set. (default: false)
     *
     * @return array|stdClass
     */
    #[\ReturnTypeWillChange] // @phan-suppress-current-line PhanUndeclaredClassAttribute for (php < 8.1)
    public function jsonSerialize(bool $asArrayWhenEmpty = false)
    {
        $json = [];
        if (isset($this->segments)) {
            $json['segments']    = $this->segments;
        }
        if (isset($this->pricePoint)) {
            $json['price_point'] = $this->pricePoint;
        }
        $json = array_merge($json, $this->additionalProperties);

        return (!$asArrayWhenEmpty && empty($json)) ? new stdClass() : $json;
    }
}
