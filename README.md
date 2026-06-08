# coachtech 勤怠管理アプリ
## 環境構築
### dockerビルド
1. `git clone https://github.com/ayadoon0720-cpu/coachtech-AttendanceManagementApp.git`
2. `cd coachtech-AttendanceManagementApp`
3. DockerDesktopアプリを立ち上げる
4. `docker-compose up -d --build`
### Laravel環境構築
1. `docker-compose exec php bash`
2. `composer install`
3. `cp .env.example .env`
4. 「.env」ファイルの一部を以下のように編集
```
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_pass
```
```
MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS=test@example.com
MAIL_FROM_NAME="AttendanceManagementApp"
```
6. アプリケーションキーの作成
```
php artisan key:generate
```
8. マイグレーションの実行
```
php artisan migrate
```
10. シーディングの実行
```
php artisan migrate --seed
```
## アカウント情報
### 一般ユーザーのログイン用
- メールアドレス：hanako@example.com
- パスワード：password
### 管理者のログイン用
- メールアドレス：admin@example.com
- パスワード：password
## 使用技術(実行環境)
- PHP8.1.34
- Laravel8.83.8
- MySQL8.0.36
## ER図
![alt](ER.png)
## 開発環境
- phpMyAdmin：http://localhost:8080/
- ログイン画面(一般ユーザー)：http://localhost/login
- ログイン画面(管理者)：http://localhost/admin/login
## テスト環境
1. テスト用データベースの作成(MySQL)
```
docker-compose exec mysql bash
mysql -u root -p
```
パスワードは「docker-compose.yml」ファイルの`MYSQL_ROOT_PASSWORD:`に設定されている`root`を入力する。
パスワード入力後：
```
CREATE DATABASE demo_test;
SHOW DATABASES;
```
2. 「database.php」ファイルの`'mysql' => [ // 中略 ],`の下に以下の項目を追加
```
'mysql_test' => [
        'driver' => 'mysql',
        'url' => env('DATABASE_URL'),
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => env('DB_PORT', '3306'),
        'database' => 'demo_test',
        'username' => 'root',
        'password' => 'root',
        'unix_socket' => env('DB_SOCKET', ''),
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => '',
        'prefix_indexes' => true,
        'strict' => true,
        'engine' => null,
        'options' => extension_loaded('pdo_mysql') ? array_filter([
          PDO::MYSQL_ATTR_SSL_CA => env.       ('MYSQL_ATTR_SSL_CA'),
        ]) : [],
],
```
3. テスト用「.env」ファイルの作成
```
docker-compose exec php bash
cp .env .env.testing
```
4. 「.env.testing」ファイルの文頭部分にある`APP_ENV`と`APP_KEY`を以下のように編集
```
APP_ENV=test
APP_KEY=
```
5. 「.env.testing」ファイルのDB設定を以下のように編集
```
DB_CONNECTION=mysql_test
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=demo_test
DB_USERNAME=root
DB_PASSWORD=root
```
6. 新たなテスト用のアプリケーションキーを追加
```
php artisan key:generate --env=testing
```
7. マイグレーションの実行
```
php artisan migrate --env=testing
```
8. 「phpunit.xml」ファイルの`DB_CONNECTION`と`DB_DATABASE`を以下のように編集
```
<server name="DB_CONNECTION" value="mysql_test"/>
<server name="DB_DATABASE" value="demo_test"/>
```
9. テストファイルの作成
```
php artisan make:test HelloTest
```
## テスト手順
本アプリでは、以下の機能について「テストケース一覧」に基づきテストを実施しました。
### 主なテスト対象機能
#### 認証機能
- 会員登録バリデーション
- ログイン・ログアウト
- メール認証
- 管理者ログイン
#### 勤怠機能
- 出勤・退勤
- 休憩(複数回対応)
- 勤怠一覧・詳細表示
- 修正申請機能
#### 管理機能
- スタッフ管理
- 勤怠一覧・詳細
- CSV出力
- 修正申請承認
### テスト結果
テスト数：81件

各機能について、正常系および異常系のテストを実施し、「テストケース一覧」に記載された期待挙動を満たしていることを確認しました。
