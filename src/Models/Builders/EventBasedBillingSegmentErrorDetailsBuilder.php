<?php

declare(strict_types=1);

/*
 * AdvancedBilling
 *
 * This file was automatically generated for Maxio by APIMATIC v3.0 ( https://www.apimatic.io ).
 */

namespace AdvancedBillingLib\Models\Builders;

use AdvancedBillingLib\Models\EventBasedBillingSegmentErrorDetails;
use Core\Utils\CoreHelper;

/**
 * Builder for model EventBasedBillingSegmentErrorDetails
 *
 * @see EventBasedBillingSegmentErrorDetails
 */
class EventBasedBillingSegmentErrorDetailsBuilder
{
    /**
     * @var EventBasedBillingSegmentErrorDetails
     */
    private $instance;

    private function __construct(EventBasedBillingSegmentErrorDetails $instance)
    {
        $this->instance = $instance;
    }

    /**
     * Initializes a new Event Based Billing Segment Error Details Builder object.
     */
    public static function init(): self
    {
        return new self(new EventBasedBillingSegmentErrorDetails());
    }

    /**
     * Sets segments field.
     *
     * @param array|null $value
     */
    public function segments(?array $value): self
    {
        $this->instance->setSegments($value);
        return $this;
    }

    /**
     * Sets price point field.
     *
     * @param string[]|null $value
     */
    public function pricePoint(?array $value): self
    {
        $this->instance->setPricePoint($value);
        return $this;
    }

    /**
     * Add an additional property to this model.
     *
     * @param string $name Name of property.
     * @param mixed $value Value of property.
     */
    public function additionalProperty(string $name, $value): self
    {
        $this->instance->addAdditionalProperty($name, $value);
        return $this;
    }

    /**
     * Initializes a new Event Based Billing Segment Error Details object.
     */
    public function build(): EventBasedBillingSegmentErrorDetails
    {
        return CoreHelper::clone($this->instance);
    }
}
