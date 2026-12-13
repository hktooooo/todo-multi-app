# Todo Manager
LaravelとReactを使用した、プロジェクト別にタスクを管理できるTodoアプリケーションです。

## 概要
プロジェクトごとにタスクを作成・管理できます。タスクはカンバン形式で表示し、進捗状況に応じて管理します。

## 主な機能
- ユーザー登録・ログイン
- Laravel SanctumによるAPIトークン認証
- プロジェクトの作成・表示・削除
- プロジェクトごとのタスク一覧表示
- タスクの作成・編集・削除
- タスクのステータス管理
  - TODO
  - DOING
  - DONE
- カンバン形式でのタスク表示

## 使用技術

### バックエンド
- PHP 8.2
- Laravel
- Laravel Sanctum
- MySQL 8.0.26

### フロントエンド
- React
- TypeScript
- Vite
- React Router
- @dnd-kit

### 開発環境
- Docker / Docker Compose
- Nginx
- phpMyAdmin
- MailHog

## 環境構築

### 1. 必要な環境

- Docker Desktop
- WSL2（Windowsの場合）
- Git

### 2. リポジトリを取得

```bash
git clone <リポジトリURL>
cd todo-multi-app
```

### 3. Dockerコンテナを起動

```bash
docker compose up -d
```

### 4. Laravelの初期設定

PHPコンテナに入ります。

```bash
docker compose exec php bash
```

`.env` ファイルがまだ存在しない場合は、`.env.example` をコピーして作成し、データベース接続情報などを環境に合わせて設定してください。

```bash
cp .env.example .env
```

アプリケーションキーを生成します。

```bash
php artisan key:generate
```

マイグレーションとSeederを実行します。

```bash
php artisan migrate --seed
```

PHPコンテナから抜ける場合：

```bash
exit
```

### 5. フロントエンドの依存パッケージ

Nodeコンテナを利用する構成の場合は、プロジェクトの `frontend` ディレクトリで依存パッケージをインストールします。

```bash
cd frontend
npm install
```

開発サーバーの起動：

```bash
npm run dev -- --host 0.0.0.0
```

※ Docker ComposeでNodeコンテナの起動時に上記処理を行う設定になっている場合は、個別に実行する必要はありません。

## アクセスURL

| サービス | URL |
|---|---|
| Laravel / Webアプリ | http://localhost |
| React / Vite | http://localhost:5173 |
| phpMyAdmin | http://localhost:8080 |
| MailHog | http://localhost:8025 |

## Docker操作

### コンテナの起動

```bash
docker compose up -d
```

### コンテナの状態確認

```bash
docker compose ps
```

### ログの確認

```bash
docker compose logs -f
```

### コンテナの停止

```bash
docker compose down
```

## Laravelコマンド

PHPコンテナ内で実行します。

```bash
# マイグレーション
php artisan migrate

# Seederの実行
php artisan db:seed

# マイグレーションとSeederをまとめて実行
php artisan migrate --seed

# マイグレーション状態の確認
php artisan migrate:status
```

開発用データを含めてデータベースを作り直す場合：

```bash
php artisan migrate:fresh --seed
```

**注意：** `migrate:fresh` は既存テーブルを削除して再作成します。登録済みのデータは削除されるため、実行前に確認してください。

## API

主なAPIエンドポイントです。

| メソッド | エンドポイント | 内容 |
|---|---|---|
| POST | `/api/register` | ユーザー登録 |
| POST | `/api/login` | ログイン |
| GET | `/api/user` | ログインユーザー情報の取得（認証必須） |
| GET | `/api/projects` | プロジェクト一覧の取得 |
| POST | `/api/projects` | プロジェクトの作成 |
| DELETE | `/api/projects/{id}` | プロジェクトの削除 |
| GET | `/api/projects/{id}/tasks` | プロジェクト内タスクの取得 |
| POST | `/api/tasks` | タスクの作成 |
| PUT | `/api/tasks/{id}` | タスクの更新 |
| DELETE | `/api/tasks/{id}` | タスクの削除 |

※ APIの詳細や実際のルート定義は `routes/api.php` を参照してください。

## データベース

データベースの接続設定はLaravelの `.env` ファイルで管理します。

Docker Compose環境では、DBホスト名にMySQLサービス名を指定します。

```dotenv
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_pass
```

※ 実際の値は `docker-compose.yml` と `.env` の設定に合わせてください。

## ディレクトリ構成

```text
todo-multi-app/
├── src/                 # Laravelアプリケーション
│   ├── app/
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   └── routes/
├── frontend/            # Reactアプリケーション
│   ├── src/
│   ├── package.json
│   └── vite.config.ts
├── docker/              # Docker関連設定
└── docker-compose.yml
```

※ 実際のマウント先やディレクトリ構成に応じて読み替えてください。
