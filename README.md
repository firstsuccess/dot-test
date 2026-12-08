# Monja Dot Test – AI Agent Demonstration

CodexによるWebシステム開発と、ChatGPT Dotによるログイン・ファイル検索・ダウンロードの業務自動化を実演する、架空データ専用サイトです。開発環境を持たない利用者にも、標準機能を使ったシステム開発の流れを紹介します。

- 公開予定サイト：[https://first-success.com/dot-test/](https://first-success.com/dot-test/)（稼働状況は未確認）
- デモ用ログインID：`demo`／パスワード：`demo`
- [Codex開発指示](codex開発指示.txt)／[Dotデモ指示](dotデモ指示.txt)

このアカウントは誰でも利用できる公開デモ用です。本番業務用の認証システムではありません。**機密情報や個人情報を配置しないでください。** サンプルデータはすべて架空です。

## 構成と機能

PHP 8.3、Apacheの`.htaccess`、HTML、CSS、Vanilla JavaScriptで構成し、データベースは使用しません。Node.js、npm、Python、Microsoft Office、追加パッケージ、ビルドは不要です。サンプルの再生成・検査にはWindows標準のPowerShellと.NETを使用します。

- PHPセッションによるログイン・ログアウトと試行回数の簡易制限
- 実ファイルから生成する一覧、名前・形式・更新日時による検索、ソート、ページ分割
- 認証後の個別ダウンロードと、ZipArchive利用時の選択ファイルのZIP取得
- 日本語・英語・中国語（簡体字）の画面、サーバー側の操作ログ
- CSV、XLSX、PDF、DOCXのサンプル計12件と、ログイン不要の指示文2件

`config.php`でセッション期間、許可拡張子、ZIPの上限、ログ保存期間を変更できます。デモ用パスワードはログイン時にハッシュ化して検証します。ログは日別で、IPアドレス自体はログに記録せず、試行制限にハッシュ値を使用します。

## 設置と検証

さくらレンタルサーバーの独立した`dot-test`ディレクトリに公開用ZIPの内容を展開し、HTTPS、PHP 8.3、Apacheのアクセス制御、logsの書き込み権限を確認します。ZIP一括取得にはPHPのZipArchiveが必要です。詳しくは[設置手順](DEPLOYMENT.md)を参照してください。更新日時はアップロードや展開で変わる場合があります。

Windows標準機能によるサンプル構造・配布ZIPの検査を実施しました。PHPの実行、実サーバーのアクセス制御、Office等でのファイルオープン、Dotによる取得は未検証です。[テスト結果](TEST-RESULT.md)を参照してください。`codex開発指示.txt`の内容と実際の開発過程の差についても同ファイルとテスト結果を確認してください。

## English

Monja Dot Test demonstrates web development with Codex and browser-based file retrieval with ChatGPT Dot. It uses PHP 8.3 and fictional sample data without a database or a build step. The public `demo` account is for demonstration only; never place sensitive information on the site. Server execution and Dot workflows require verification after deployment.
