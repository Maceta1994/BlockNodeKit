<?php
/**
 * Tests for BlockNodeKit
 */

use PHPUnit\Framework\TestCase;
use Blocknodekit\Blocknodekit;

class BlocknodekitTest extends TestCase {
    private Blocknodekit $instance;

    protected function setUp(): void {
        $this->instance = new Blocknodekit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Blocknodekit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
