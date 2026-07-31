<?php

namespace App\Console\Commands;

use App\Models\Item;
use App\Models\Quest;
use App\Models\QuestDrop;
use Illuminate\Console\Command;

class ImportQuestDrops extends Command
{
    protected $signature = 'import:quest-drops {file}';

    protected $description = 'CSVからクエストのドロップ情報を取り込む';

    public function handle(): int
    {
        $path = $this->argument('file');

        if (!file_exists($path)) {
            $this->error("ファイルが見つかりません: {$path}");
            return 1;
        }

        // CSVを1行ずつ配列に読み込む(改行・空行は除去)
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        array_shift($lines); // 1行目(ヘッダー)を捨てる

        $count = 0;
        foreach ($lines as $line) {
            [$questName, $stamina, $itemName, $dropRate] = str_getcsv($line);

            // クエスト: 同名があれば更新、なければ作成
            $quest = Quest::updateOrCreate(
                ['name' => $questName],
                ['stamina' => (int) $stamina, 'drop_rate' => 0]
            );

            // 素材: 同名があればそれを使う、なければ作成
            $item = Item::firstOrCreate(['name' => $itemName]);

            // ドロップ情報: 同じクエスト×素材があれば率を更新、なければ作成
            QuestDrop::updateOrCreate(
                ['quest_id' => $quest->id, 'item_id' => $item->id],
                ['drop_rate' => (float) $dropRate]
            );

            $count++;
        }

        $this->info("{$count}件のドロップ情報を取り込みました。");

        return 0;
    }
}
