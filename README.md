# PHP Mago カスタムルール設定

[mago](https://github.com/carthage-software/mago) を使った DDD レイヤードアーキテクチャ向けの静的解析ルール設定です。

## 前提とするディレクトリ構造

```
src/
├── Domain/                          # ドメイン層（最もコア）
│   ├── User/
│   │   ├── Entity/
│   │   │   └── User.php             # readonly class
│   │   ├── ValueObject/
│   │   │   ├── UserId.php           # final readonly class
│   │   │   └── UserEmail.php
│   │   ├── Repository/
│   │   │   └── UserRepository.php   # interface
│   │   ├── Event/
│   │   │   └── UserCreatedEvent.php # final readonly class
│   │   ├── Exception/
│   │   │   └── UserNotFoundException.php
│   │   └── Enum/
│   │       └── UserStatus.php       # enum のみ
│   └── Order/
│       └── ...
├── Application/                     # アプリケーション層
│   ├── Service/
│   │   └── UserRegistrationService.php  # final class
│   └── UseCase/
│       └── RegisterUserUseCase.php      # final class
├── Infrastructure/                  # インフラストラクチャ層
│   ├── Repository/
│   │   └── DoctrineUserRepository.php   # final class, implements UserRepository
│   └── Dto/
│       └── UserResponseDto.php          # final readonly class
└── Presentation/                    # プレゼンテーション層
    └── Controller/
        └── UserController.php           # final class
```

## 要件への対応状況

### mago デフォルト機能で対応可能

| # | 要件 | mago 機能 | 設定箇所 |
|---|------|-----------|----------|
| 1 | ディレクトリの依存関係を制限 | Guard Perimeter (`layering` + `rules`) | `[guard.perimeter]` |
| 2 | クラス命名規則を制限 | Guard Structural (`must_be_named`) | `[[guard.structural.rules]]` |
| 3 | 完全コンストラクタを強制 | Analyzer (`check-missing-type-hints`) + Guard Structural (`must_be_readonly`) | `[analyzer]` + `[[guard.structural.rules]]` |

### mago デフォルト機能では対応不可（スキップ）

| # | 要件 | 理由 |
|---|------|------|
| 4 | 例外を使ってもいいディレクトリと使ってはいけないディレクトリの強制 | `throw` 文の使用をディレクトリ単位で制限するルールは未提供 |
| 5 | 一時変数の上書きを禁止 | 変数の再代入を検出・禁止するルールは未提供 |
| 6 | 集約ルート1つに対してリポジトリ1つの強制 | ドメインモデリングの意味を理解した制約は未提供 |
| 7 | 集約ルートエンティティが集約外エンティティの実体を持たず ID 参照のみとする強制 | プロパティの型が他の集約の Entity か ValueObject(ID) かを判別する機能は未提供 |
| 8 | ドメイン層でプリミティブ型を扱ってはいけない強制 | メソッド引数・戻り値の型がプリミティブかどうかをディレクトリ単位で制限するルールは未提供 |

> **補足**: 4〜8 は [PHPStan](https://phpstan.org/) や [Deptrac](https://github.com/qossmic/deptrac) のカスタムルール、
> または [PHP Arkitect](https://github.com/phparkitect/arkitect) 等を併用して対応する方法が考えられます。

## mago のインストール

```bash
# Homebrew
brew install carthage-software/tap/mago

# Composer
composer require --dev carthage-software/mago

# Shell script
curl --proto '=https' --tlsv1.2 -sSf https://carthage.software/mago.sh | bash
```

## 使い方

```bash
# リンター実行
mago lint

# Guard（アーキテクチャ検証）実行
mago guard

# 静的解析実行
mago analyze

# 自動修正
mago lint --fix

# フォーマット
mago format
```

## 参考リンク

- [Mago 公式ドキュメント](https://mago.carthage.software/)
- [Architectural Guard Overview](https://mago.carthage.software/tools/guard/overview)
- [Configuration Reference](https://mago.carthage.software/guide/configuration)
- [Rules & Categories](https://mago.carthage.software/tools/linter/rules-and-categories)
- [GitHub Repository](https://github.com/carthage-software/mago)
