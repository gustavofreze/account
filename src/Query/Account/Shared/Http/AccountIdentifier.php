<?php

declare(strict_types=1);

namespace Account\Query\Account\Shared\Http;

use Account\Query\Shared\Http\InvalidRequest;
use Psr\Container\ContainerInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Routing\Route;
use TinyBlocks\Uuid\AnyUuid;

final readonly class AccountIdentifier
{
    private function __construct(public string $value)
    {
    }

    public static function from(ServerRequestInterface $request): AccountIdentifier
    {
        /** @var Route<ContainerInterface> $route */
        $route = $request->getAttribute('__route__');
        $accountId = $route->getArgument('accountId');

        $identifier = AnyUuid::tryFromString(value: $accountId);

        if (is_null($identifier)) {
            $template = 'The value <%s> is not a valid UUID.';

            throw new InvalidRequest(reason: sprintf($template, $accountId));
        }

        return new AccountIdentifier(value: $identifier->toString());
    }
}
