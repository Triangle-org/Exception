<?php

/**
 * @package     Triangle Exception
 * @link        https://github.com/Triangle-org/Exception
 *
 * @author      Ivan Zorin <creator@localzet.com>
 * @copyright   Copyright © 2016-2026 Localzet Group. All rights reserved.
 * @license     https://www.gnu.org/licenses/agpl-3.0 GNU Affero General Public License v3.0
 *
 *              This program is free software: you can redistribute it and/or modify
 *              it under the terms of the GNU Affero General Public License as published
 *              by the Free Software Foundation, either version 3 of the License, or
 *              (at your option) any later version.
 *
 *              This program is distributed in the hope that it will be useful,
 *              but WITHOUT ANY WARRANTY; without even the implied warranty of
 *              MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 *              GNU Affero General Public License for more details.
 *
 *              You should have received a copy of the GNU Affero General Public License
 *              along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

namespace Triangle\Exception\Tests;

use PHPUnit\Framework\TestCase;
use RuntimeException;
use Throwable;
use Triangle\Exception\AuthorizationDeniedException;
use Triangle\Exception\BusinessException;
use Triangle\Exception\ExceptionInterface;
use Triangle\Exception\FileException;
use Triangle\Exception\HttpClientFailureException;
use Triangle\Exception\HttpRequestFailedException;
use Triangle\Exception\InvalidAccessException;
use Triangle\Exception\InvalidAccessTokenException;
use Triangle\Exception\InvalidAuthorizationCodeException;
use Triangle\Exception\InvalidAuthorizationException;
use Triangle\Exception\InvalidAuthorizationStateException;
use Triangle\Exception\InvalidInputException;
use Triangle\Exception\InvalidOauthTokenException;
use Triangle\Exception\InvalidTokenException;
use Triangle\Exception\MissingInputException;
use Triangle\Exception\NotFoundException;
use Triangle\Exception\NotImplementedException;
use Triangle\Exception\UnexpectedApiResponseException;
use UnexpectedValueException;

final class ExceptionHierarchyTest extends TestCase
{
    /** @return array<class-string, class-string> */
    public static function exceptionParents(): array
    {
        return [
            AuthorizationDeniedException::class => InvalidAuthorizationException::class,
            BusinessException::class => RuntimeException::class,
            FileException::class => RuntimeException::class,
            HttpClientFailureException::class => UnexpectedValueException::class,
            HttpRequestFailedException::class => UnexpectedValueException::class,
            InvalidAccessException::class => BusinessException::class,
            InvalidAccessTokenException::class => InvalidTokenException::class,
            InvalidAuthorizationCodeException::class => InvalidAuthorizationException::class,
            InvalidAuthorizationException::class => InvalidAccessException::class,
            InvalidAuthorizationStateException::class => InvalidAuthorizationException::class,
            InvalidInputException::class => BusinessException::class,
            InvalidOauthTokenException::class => InvalidTokenException::class,
            InvalidTokenException::class => InvalidAccessException::class,
            MissingInputException::class => InvalidInputException::class,
            NotFoundException::class => BusinessException::class,
            NotImplementedException::class => UnexpectedValueException::class,
            UnexpectedApiResponseException::class => UnexpectedValueException::class,
        ];
    }

    public function test_exception_types_keep_their_parent_and_contract(): void
    {
        foreach (self::exceptionParents() as $exceptionClass => $parentClass) {
            $exception = new $exceptionClass('test message');

            self::assertInstanceOf($parentClass, $exception, $exceptionClass);
            self::assertInstanceOf(ExceptionInterface::class, $exception, $exceptionClass);
            self::assertInstanceOf(Throwable::class, $exception, $exceptionClass);
            self::assertSame('test message', $exception->getMessage(), $exceptionClass);
        }
    }

    public function test_not_found_exception_implements_psr_container_contract(): void
    {
        self::assertInstanceOf(
            \Psr\Container\NotFoundExceptionInterface::class,
            new NotFoundException('resource not found'),
        );
    }
}
