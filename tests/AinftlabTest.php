<?php
/**
 * Tests for AINFTLab
 */

use PHPUnit\Framework\TestCase;
use Ainftlab\Ainftlab;

class AinftlabTest extends TestCase {
    private Ainftlab $instance;

    protected function setUp(): void {
        $this->instance = new Ainftlab(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Ainftlab::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
