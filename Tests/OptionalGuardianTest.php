<?php

declare(strict_types=1);

namespace Survos\TheGuardianBundle\Tests;

use Guardian\GuardianAPI;
use PHPUnit\Framework\TestCase;
use Survos\TheGuardianBundle\Service\TheGuardianService;

final class OptionalGuardianTest extends TestCase
{
    public function testClientIsOnlyRequiredWhenBuildingAQuery(): void
    {
        $service = new TheGuardianService('test');
        if (class_exists(GuardianAPI::class)) {
            self::assertInstanceOf(\Guardian\Entity\Content::class, $service->contentApi());
            self::assertInstanceOf(\Guardian\Entity\Tags::class, $service->tagsApi());

            return;
        }

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('composer require nonsoniyi/the-guardian-api-client');
        $service->contentApi();
    }
}
