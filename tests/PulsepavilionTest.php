<?php
/**
 * Tests for pulsepavilion
 */

use PHPUnit\Framework\TestCase;
use Pulsepavilion\Pulsepavilion;

class PulsepavilionTest extends TestCase {
    private Pulsepavilion $instance;

    protected function setUp(): void {
        $this->instance = new Pulsepavilion(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Pulsepavilion::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
