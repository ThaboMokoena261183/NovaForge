<?php
/**
 * Tests for NovaForge
 */

use PHPUnit\Framework\TestCase;
use Novaforge\Novaforge;

class NovaforgeTest extends TestCase {
    private Novaforge $instance;

    protected function setUp(): void {
        $this->instance = new Novaforge(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Novaforge::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
