<?php

namespace Tests\Feature;

use Tests\TestCase;

class GachaApiTest extends TestCase
{
    public function test_ガチャAPIで10連の結果が返る(): void
    {
        // pulled=0 (まだ引いていない状態) で10連
        $response = $this->postJson('/api/gacha/draw', ['pulled' => 0]);

        $response->assertOk();
        $response->assertJsonCount(10, 'results');
    }
}