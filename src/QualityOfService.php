<?php

declare(strict_types=1);

namespace PhpMqtt\Client;

/**
 * Delivery levels shared by MQTT 3 and MQTT 5.
 *
 * @package PhpMqtt\Client
 */
final class QualityOfService
{
    public const AT_MOST_ONCE  = 0;
    public const AT_LEAST_ONCE = 1;
    public const EXACTLY_ONCE  = 2;

    private function __construct()
    {
    }
}
