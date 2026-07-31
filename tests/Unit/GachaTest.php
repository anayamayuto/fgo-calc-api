<?php

namespace Tests\Unit;

use App\Services\GachaService;
use PHPUnit\Framework\TestCase;

class GachaTest extends TestCase
{
    public function test_乱数0008未満はPU星5サーヴァント(): void
    {
        $service = new GachaService();
        $this->assertSame('pickup', $service->pullResult(0.005));
    }

    public function test_乱数0009は星5サーヴァント(): void
    {
        $service = new GachaService();
        $this->assertSame('servant5', $service->pullResult(0.009));
    }

    public function test_乱数003は星5概念礼装(): void
    {
        $service = new GachaService();
        $this->assertSame('ce5', $service->pullResult(0.03));
    }

    public function test_乱数006は星4サーヴァント(): void
    {
        $service = new GachaService();
        $this->assertSame('servant4', $service->pullResult(0.06));
    }

    public function test_乱数015は星4概念礼装(): void
    {
        $service = new GachaService();
        $this->assertSame('ce4', $service->pullResult(0.15));
    }

    public function test_乱数04は星3サーヴァント(): void
    {
        $service = new GachaService();
        $this->assertSame('servant3', $service->pullResult(0.4));
    }

    public function test_乱数09は星3概念礼装(): void
    {
        $service = new GachaService();
        $this->assertSame('ce3', $service->pullResult(0.9));
    }

    public function test_330連目は天井で確定ピックアップ(): void
    {
        $service = new GachaService();
        $this->assertSame('pickup', $service->drawWithCeiling(0.5, 330));
    }

    public function test_329連目までは通常抽選(): void
    {
        $service = new GachaService();
        $this->assertSame('servant3', $service->drawWithCeiling(0.5, 100));
    }

    public function test_天井を超えた331連目は通常抽選に戻る(): void
    {
        $service = new GachaService();
        $this->assertSame('servant3', $service->drawWithCeiling(0.5, 331));
    }

    public function test_pickupの回数を数えられる(): void
    {
        $service = new GachaService();
        $rolls = [0.005, 0.9, 0.007, 0.5];
        $this->assertSame(2, $service->countPickups($rolls));
    }

    public function test_10連の結果を返し天井回で確定ピックアップ(): void
    {
        $service = new GachaService();
        $results = $service->drawTen(320);
        $this->assertCount(10, $results);
        $this->assertSame('pickup', $results[9]);
    }
}