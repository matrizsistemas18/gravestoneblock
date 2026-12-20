<?php
/**
 * Tests for gravestoneblock
 */

use PHPUnit\Framework\TestCase;
use Gravestoneblock\Gravestoneblock;

class GravestoneblockTest extends TestCase {
    private Gravestoneblock $instance;

    protected function setUp(): void {
        $this->instance = new Gravestoneblock(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Gravestoneblock::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
