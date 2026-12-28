<?php

declare(strict_types=1);

namespace Spipu\DashboardBundle\Tests\Unit\Entity;

use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Spipu\DashboardBundle\Entity\DashboardConfig;

#[AllowMockObjectsWithoutExpectations]
#[CoversClass(DashboardConfig::class)]
class DashboardConfigTest extends TestCase
{
    public function testContent(): void
    {
        $entity = new DashboardConfig();
        $this->assertSame(['rows' => []], $entity->getContent());

        $content = ['rows' => [['cols' => []]]];
        $entity->setContent($content);
        $this->assertSame($content, $entity->getContent());

        $entity->setContent(null);
        $this->assertSame(['rows' => []], $entity->getContent());
    }
}
