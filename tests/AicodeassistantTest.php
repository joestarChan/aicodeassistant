<?php
/**
 * Tests for aicodeassistant
 */

use PHPUnit\Framework\TestCase;
use Aicodeassistant\Aicodeassistant;

class AicodeassistantTest extends TestCase {
    private Aicodeassistant $instance;

    protected function setUp(): void {
        $this->instance = new Aicodeassistant(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Aicodeassistant::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
