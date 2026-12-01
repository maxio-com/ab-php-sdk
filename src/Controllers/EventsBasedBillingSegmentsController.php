<?php

declare(strict_types=1);

/*
 * AdvancedBilling
 *
 * This file was automatically generated for Maxio by APIMATIC v3.0 ( https://www.apimatic.io ).
 */

namespace AdvancedBillingLib\Controllers;

use AdvancedBillingLib\Exceptions\ApiException;
use AdvancedBillingLib\Exceptions\EventBasedBillingListSegmentsErrorsException;
use AdvancedBillingLib\Exceptions\EventBasedBillingSegmentException;
use AdvancedBillingLib\Exceptions\EventBasedBillingSegmentWriteErrorResponseException;
use AdvancedBillingLib\Exceptions\SegmentPricePointErrorsException;
use AdvancedBillingLib\Models\BulkCreateSegments;
use AdvancedBillingLib\Models\BulkUpdateSegments;
use AdvancedBillingLib\Models\CreateSegmentRequest;
use AdvancedBillingLib\Models\ListSegmentsResponse;
use AdvancedBillingLib\Models\SegmentResponse;
use AdvancedBillingLib\Models\UpdateSegmentRequest;
use Core\Request\Parameters\BodyParam;
use Core\Request\Parameters\HeaderParam;
use Core\Request\Parameters\QueryParam;
use Core\Request\Parameters\TemplateParam;
use Core\Response\Types\ErrorType;
use CoreInterfaces\Core\Request\RequestMethod;

class EventsBasedBillingSegmentsController extends BaseController
{
    /**
     * Creates a new segment for a component with a segmented metric. It allows you to specify properties
     * to bill upon and prices for each Segment. You can only pass as many "property_values" as the related
     * Metric has segmenting properties defined.
     *
     * You may specify component and/or price point by using either the numeric ID or the `handle:gold`
     * syntax.
     *
     * ## Custom Price Points
     *
     * This endpoint changes segments on catalog price points only. If the price point is a subscription's
     * custom price point, the request returns `422 Unprocessable Entity` with a `price_point` error such
     * as "Segments on a subscription's custom price point can't be changed here. Set them with
     * custom_price on the subscription or component endpoints.", and nothing is saved. To change a
     * subscription's segment rates, send `custom_price.segments` to [Update
     * Subscription]($e/Subscriptions/updateSubscription).
     *
     * @param string $componentId ID or Handle for the Component
     * @param string $pricePointId ID or Handle for the Price Point belonging to the Component
     * @param CreateSegmentRequest|null $body
     *
     * @return SegmentResponse Response from the API call
     *
     * @throws ApiException Thrown if API call fails
     */
    public function createSegment(
        string $componentId,
        string $pricePointId,
        ?CreateSegmentRequest $body = null
    ): SegmentResponse {
        $_reqBuilder = $this->requestBuilder(
            RequestMethod::POST,
            '/components/{component_id}/price_points/{price_point_id}/segments.json'
        )
            ->auth('BasicAuth')
            ->parameters(
                TemplateParam::init('component_id', $componentId)->required(),
                TemplateParam::init('price_point_id', $pricePointId)->required(),
                HeaderParam::init('Content-Type', 'application/json'),
                BodyParam::init($body)
            );

        $_resHandler = $this->responseHandler()
            ->throwErrorOn('404', ErrorType::initWithErrorTemplate('Not Found:\'{$response.body}\''))
            ->throwErrorOn(
                '422',
                ErrorType::initWithErrorTemplate(
                    'HTTP Response Not OK. Status code: {$statusCode}. Response: \'{$response.body}\'.',
                    EventBasedBillingSegmentWriteErrorResponseException::class
                )
            )
            ->type(SegmentResponse::class);

        return $this->execute($_reqBuilder, $_resHandler);
    }

    /**
     * Lists segments created for a given price point, in order of creation.
     *
     * You can pass `page` and `per_page` parameters in order to access all of the segments. By default it
     * will return `30` records. You can set `per_page` to `200` at most.
     *
     * You may specify component and/or price point by using either the numeric ID or the `handle:gold`
     * syntax.
     *
     * ## Subscription Segment Rates
     *
     * This endpoint also returns the segments of a subscription's custom price point, including segment
     * rates set through `custom_price.segments` on [Create
     * Subscription]($e/Subscriptions/createSubscription) or [Update
     * Subscription]($e/Subscriptions/updateSubscription). Use the subscription component's
     * `price_point_id`, available from [Read Subscription
     * Component]($e/Subscription%20Components/readSubscriptionComponent).
     *
     * @param array $options Array with all options for search
     *
     * @return ListSegmentsResponse Response from the API call
     *
     * @throws ApiException Thrown if API call fails
     */
    public function listSegmentsForPricePoint(array $options): ListSegmentsResponse
    {
        $_reqBuilder = $this->requestBuilder(
            RequestMethod::GET,
            '/components/{component_id}/price_points/{price_point_id}/segments.json'
        )
            ->auth('BasicAuth')
            ->parameters(
                TemplateParam::init('component_id', $options)->extract('componentId')->required(),
                TemplateParam::init('price_point_id', $options)->extract('pricePointId')->required(),
                QueryParam::init('page', $options)->commaSeparated()->extract('page', 1),
                QueryParam::init('per_page', $options)->commaSeparated()->extract('perPage', 30),
                QueryParam::init('filter', $options)->commaSeparated()->extract('filter'),
                QueryParam::init('currency_prices', $options)->commaSeparated()->extract('currencyPrices')
            );

        $_resHandler = $this->responseHandler()
            ->throwErrorOn('404', ErrorType::initWithErrorTemplate('Not Found:\'{$response.body}\''))
            ->throwErrorOn(
                '422',
                ErrorType::initWithErrorTemplate(
                    'HTTP Response Not OK. Status code: {$statusCode}. Response: \'{$response.body}\'.',
                    EventBasedBillingListSegmentsErrorsException::class
                )
            )
            ->type(ListSegmentsResponse::class);

        return $this->execute($_reqBuilder, $_resHandler);
    }

    /**
     * Updates a single segment for a component with a segmented metric. You can also update the pricing
     * for the segment.
     *
     * You can specify component and/or price point by using either the numeric ID or the `handle:gold`
     * syntax.
     *
     * ## Custom Price Points
     *
     * This endpoint changes segments on catalog price points only. If the segment belongs to a
     * subscription's custom price point, or the `price_point_id` in the URL names one, the request returns
     * `422 Unprocessable Entity` with a `price_point` error such as "Segments on a subscription's custom
     * price point can't be changed here. Set them with custom_price on the subscription or component
     * endpoints.", and nothing is saved. To change a subscription's segment rates, send `custom_price.
     * segments` to [Update Subscription]($e/Subscriptions/updateSubscription).
     *
     * @param string $componentId ID or Handle of the Component
     * @param string $pricePointId ID or Handle of the Price Point belonging to the Component
     * @param float $id The ID of the Segment
     * @param UpdateSegmentRequest|null $body
     *
     * @return SegmentResponse Response from the API call
     *
     * @throws ApiException Thrown if API call fails
     */
    public function updateSegment(
        string $componentId,
        string $pricePointId,
        float $id,
        ?UpdateSegmentRequest $body = null
    ): SegmentResponse {
        $_reqBuilder = $this->requestBuilder(
            RequestMethod::PUT,
            '/components/{component_id}/price_points/{price_point_id}/segments/{id}.json'
        )
            ->auth('BasicAuth')
            ->parameters(
                TemplateParam::init('component_id', $componentId)->required(),
                TemplateParam::init('price_point_id', $pricePointId)->required(),
                TemplateParam::init('id', $id)->required(),
                HeaderParam::init('Content-Type', 'application/json'),
                BodyParam::init($body)
            );

        $_resHandler = $this->responseHandler()
            ->throwErrorOn('404', ErrorType::initWithErrorTemplate('Not Found:\'{$response.body}\''))
            ->throwErrorOn(
                '422',
                ErrorType::initWithErrorTemplate(
                    'HTTP Response Not OK. Status code: {$statusCode}. Response: \'{$response.body}\'.',
                    EventBasedBillingSegmentWriteErrorResponseException::class
                )
            )
            ->type(SegmentResponse::class);

        return $this->execute($_reqBuilder, $_resHandler);
    }

    /**
     * Deletes a segment with the specified ID.
     *
     * You may specify component and/or price point by using either the numeric ID or the `handle:gold`
     * syntax.
     *
     * ## Custom Price Points
     *
     * This endpoint changes segments on catalog price points only. If the segment belongs to a
     * subscription's custom price point, the request returns `422 Unprocessable Entity` with a
     * `price_point` error such as "Segments on a subscription's custom price point can't be changed here.
     * Set them with custom_price on the subscription or component endpoints.", and nothing is saved. The
     * check uses the segment's own price point, whichever `price_point_id` the URL names. To change a
     * subscription's segment rates, send `custom_price.segments` to [Update
     * Subscription]($e/Subscriptions/updateSubscription).
     *
     * @param string $componentId ID or Handle of the Component
     * @param string $pricePointId ID or Handle of the Price Point belonging to the Component
     * @param float $id The ID of the Segment
     *
     * @return void Response from the API call
     *
     * @throws ApiException Thrown if API call fails
     */
    public function deleteSegment(string $componentId, string $pricePointId, float $id): void
    {
        $_reqBuilder = $this->requestBuilder(
            RequestMethod::DELETE,
            '/components/{component_id}/price_points/{price_point_id}/segments/{id}.json'
        )
            ->auth('BasicAuth')
            ->parameters(
                TemplateParam::init('component_id', $componentId)->required(),
                TemplateParam::init('price_point_id', $pricePointId)->required(),
                TemplateParam::init('id', $id)->required()
            );

        $_resHandler = $this->responseHandler()
            ->throwErrorOn('404', ErrorType::initWithErrorTemplate('Not Found:\'{$response.body}\''))
            ->throwErrorOn(
                '422',
                ErrorType::initWithErrorTemplate(
                    'HTTP Response Not OK. Status code: {$statusCode}. Response: \'{$response.body}\'.',
                    SegmentPricePointErrorsException::class
                )
            );

        $this->execute($_reqBuilder, $_resHandler);
    }

    /**
     * Creates multiple segments in one request. The array of segments can contain up to `2000` records.
     *
     * If any of the records contain an error the whole request would fail and none of the requested
     * segments get created. The error response contains a message for only the one segment that failed
     * validation, with the corresponding index in the array.
     *
     * You may specify component and/or price point by using either the numeric ID or the `handle:gold`
     * syntax.
     *
     * ## Custom Price Points
     *
     * This endpoint changes segments on catalog price points only. If the price point is a subscription's
     * custom price point, the request returns `422 Unprocessable Entity` with a `price_point` error such
     * as "Segments on a subscription's custom price point can't be changed here. Set them with
     * custom_price on the subscription or component endpoints.", and nothing is saved. To change a
     * subscription's segment rates, send `custom_price.segments` to [Update
     * Subscription]($e/Subscriptions/updateSubscription).
     *
     * @param string $componentId ID or Handle for the Component
     * @param string $pricePointId ID or Handle for the Price Point belonging to the Component
     * @param BulkCreateSegments|null $body
     *
     * @return ListSegmentsResponse Response from the API call
     *
     * @throws ApiException Thrown if API call fails
     */
    public function bulkCreateSegments(
        string $componentId,
        string $pricePointId,
        ?BulkCreateSegments $body = null
    ): ListSegmentsResponse {
        $_reqBuilder = $this->requestBuilder(
            RequestMethod::POST,
            '/components/{component_id}/price_points/{price_point_id}/segments/bulk.json'
        )
            ->auth('BasicAuth')
            ->parameters(
                TemplateParam::init('component_id', $componentId)->required(),
                TemplateParam::init('price_point_id', $pricePointId)->required(),
                HeaderParam::init('Content-Type', 'application/json'),
                BodyParam::init($body)
            );

        $_resHandler = $this->responseHandler()
            ->throwErrorOn('404', ErrorType::initWithErrorTemplate('Not Found:\'{$response.body}\''))
            ->throwErrorOn(
                '422',
                ErrorType::initWithErrorTemplate(
                    'HTTP Response Not OK. Status code: {$statusCode}. Response: \'{$response.body}\'.',
                    EventBasedBillingSegmentException::class
                )
            )
            ->type(ListSegmentsResponse::class);

        return $this->execute($_reqBuilder, $_resHandler);
    }

    /**
     * Updates multiple segments in one request. The array of segments can contain up to `1000` records.
     *
     * If any of the records contain an error the whole request would fail and none of the requested
     * segments get updated. The error response contains a message for only the one segment that failed
     * validation, with the corresponding index in the array.
     *
     * You may specify component and/or price point by using either the numeric ID or the `handle:gold`
     * syntax.
     *
     * ## Custom Price Points
     *
     * This endpoint changes segments on catalog price points only. If the price point is a subscription's
     * custom price point, the request returns `422 Unprocessable Entity` with a `price_point` error such
     * as "Segments on a subscription's custom price point can't be changed here. Set them with
     * custom_price on the subscription or component endpoints.", and nothing is saved. To change a
     * subscription's segment rates, send `custom_price.segments` to [Update
     * Subscription]($e/Subscriptions/updateSubscription).
     *
     * @param string $componentId ID or Handle for the Component
     * @param string $pricePointId ID or Handle for the Price Point belonging to the Component
     * @param BulkUpdateSegments|null $body
     *
     * @return ListSegmentsResponse Response from the API call
     *
     * @throws ApiException Thrown if API call fails
     */
    public function bulkUpdateSegments(
        string $componentId,
        string $pricePointId,
        ?BulkUpdateSegments $body = null
    ): ListSegmentsResponse {
        $_reqBuilder = $this->requestBuilder(
            RequestMethod::PUT,
            '/components/{component_id}/price_points/{price_point_id}/segments/bulk.json'
        )
            ->auth('BasicAuth')
            ->parameters(
                TemplateParam::init('component_id', $componentId)->required(),
                TemplateParam::init('price_point_id', $pricePointId)->required(),
                HeaderParam::init('Content-Type', 'application/json'),
                BodyParam::init($body)
            );

        $_resHandler = $this->responseHandler()
            ->throwErrorOn('404', ErrorType::initWithErrorTemplate('Not Found:\'{$response.body}\''))
            ->throwErrorOn(
                '422',
                ErrorType::initWithErrorTemplate(
                    'HTTP Response Not OK. Status code: {$statusCode}. Response: \'{$response.body}\'.',
                    EventBasedBillingSegmentException::class
                )
            )
            ->type(ListSegmentsResponse::class);

        return $this->execute($_reqBuilder, $_resHandler);
    }
}
