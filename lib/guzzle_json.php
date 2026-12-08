<?php

declare(strict_types=1);

namespace XeroAPI\XeroPHP;

use GuzzleHttp\Exception\InvalidArgumentException;

/**
 * Guzzle 7 deprecated GuzzleHttp\json_encode() and Guzzle 8 removed it.
 * Keep the old behaviour: return a JSON string, or throw when encoding fails.
 */
function json_encode(mixed $value, int $options = 0, int $depth = 512): string
{
    $json = \json_encode($value, $options, $depth);
    if (\JSON_ERROR_NONE !== \json_last_error() || !\is_string($json)) {
        throw new InvalidArgumentException('json_encode error: '.\json_last_error_msg());
    }

    return $json;
}
