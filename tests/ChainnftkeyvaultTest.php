<?php
/**
 * Tests for ChainNFTKeyVault
 */

use PHPUnit\Framework\TestCase;
use Chainnftkeyvault\Chainnftkeyvault;

class ChainnftkeyvaultTest extends TestCase {
    private Chainnftkeyvault $instance;

    protected function setUp(): void {
        $this->instance = new Chainnftkeyvault(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Chainnftkeyvault::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
