<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\User;
use App\Models\Project;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        // ユーザー取得
        $user = User::where('email', 'test@example.com')->first();

        // プロジェクト取得
        $project = Project::first();

        if (!$user || !$project) {
            return;
        }

        $tasks = [
            [
                'title' => '営業資料の作成',
                'description' => '新規顧客向けの営業資料を作成する',
                'status' => 'todo',
                'due_date' => '2026-12-15',
            ],
            [
                'title' => '顧客リストの整理',
                'description' => '既存顧客の情報を整理する',
                'status' => 'todo',
                'due_date' => '2026-12-17',
            ],
            [
                'title' => '見積書の作成',
                'description' => 'A社向けの見積書を作成する',
                'status' => 'doing',
                'due_date' => '2026-12-18',
            ],
            [
                'title' => 'システム設計書の確認',
                'description' => '設計書のレビューを実施する',
                'status' => 'doing',
                'due_date' => '2026-12-20',
            ],
            [
                'title' => 'メール返信',
                'description' => '取引先からの問い合わせに返信する',
                'status' => 'done',
                'due_date' => '2026-12-10',
            ],
        ];

        foreach ($tasks as $task) {
            Task::create([
                'title' => $task['title'],
                'description' => $task['description'],
                'status' => $task['status'],
                'due_date' => $task['due_date'],
                'project_id' => $project->id,
                'assigned_user_id' => $user->id,
            ]);
        }
    }
}