<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImportQuestDropsTest extends TestCase
{
    use RefreshDatabase;

    public function test_CSVからクエストドロップを取り込める(): void
    {
        // テスト用の小さなCSVを用意
        $csv = "quest_name,stamina,item_name,drop_rate\n"
            . "冬木・現界の森,5,凶骨,0.30\n"
            . "オルレアン・ティーニュの村,10,凶骨,0.75\n";
        $path = storage_path('app/test_drops.csv');
        file_put_contents($path, $csv);

        // インポートコマンドを実行
        $this->artisan('import:quest-drops', ['file' => $path])
            ->assertExitCode(0);

        // 取り込まれているか検証
        $this->assertDatabaseHas('items', ['name' => '凶骨']);
        $this->assertDatabaseHas('quests', ['name' => '冬木・現界の森', 'stamina' => 5]);
        $this->assertDatabaseCount('quest_drops', 2);

        unlink($path);
    }
}