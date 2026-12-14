# CLAUDE.md

Knihovna `flexsyscz/flash-messages`: typované flash zprávy s titulkem pro Nette presentery a komponenty (trait nad `Nette\Application\UI\Control::flashMessage()`).

Společná pravidla knihoven (PHP verze, DressCode, CI, konvence, vydávání) jsou v nadřazeném `../CLAUDE.md`. Tady je jen to, co je specifické pro tento balíček.

## Prostředí

- Závislosti: `nette/application ^3.2.3`, `nette/utils ^4.0`. Dev: `nette/tester`, `phpstan/phpstan ^2.2`, `phpstan/phpstan-nette`.
  - `nette/application` 3.2.0–3.2.2 přijímá v `Control::flashMessage()` jen `HtmlStringable`, `Message` by skončila `TypeError`. Hlídá to `FlashMessagesTest::testNetteCompatibility()`.
  - PHPStan před 2.2 hlásí v traitu „always true/false“ pro `method_exists()` podle jednotlivých tříd, které ho používají.
- Autoload: PSR-4 `Flexsyscz\FlashMessages\` → `src/`, dev `Tests\FlashMessages\Fixtures\` → `tests/FlashMessages/Fixtures/`.

## Příkazy

```sh
./run-tests.sh           # PHPStan (src/ i tests/) + testy na PHP 8.1–8.4
./check-cs.sh            # DressCode kontrola
./fix-cs.sh              # DressCode oprava
```

## Struktura

- `src/FlashMessages.php`: trait pro potomky `Control`/`Presenter`. `flashMessage()` přijímá jen `Message` a typ jako `string` nebo `MessageType`, jinak hází `InvalidArgumentException`. Při AJAXu překreslí snippet `flashes` presenteru i komponenty, která zprávu vytvořila. Zkratky `flashInfo/Warning/Error/Success(string $message, ?string $caption)` přeloží text i titulek přes `$this->translate()`, pokud metoda existuje (dodává ji `flexsyscz/localization`).
- `src/Message.php`: readonly `text`, `caption`, `created` (nativní `DateTimeImmutable`), deprecated alias `name` (= `caption`). Je jen `Stringable`, Latte ji escapuje. `__unserialize()` obnoví i zprávy uložené ve flash session verzí 2.0 (`name`, Nextras `DateTimeImmutable`).
- `src/HtmlMessage.php`: potomek `Message` s `HtmlStringable`, Latte ji neescapuje. Jediná cesta pro HTML ve zprávě.
- `src/MessageType.php`: enum `info`, `warning`, `danger` (Error), `success` (třídy Bootstrapu).
- `src/FlashMessage.php`: abstraktní třída jen pro typování `$flashes` v šablonách, nikde se neinstancuje.
- `tests/`: Nette Tester, `TestCase` s `@testCase`.
  - `Fixtures/Control.php` a `Presenter.php` jsou zjednodušené náhrady Nette tříd (zaznamenávají zprávy a překreslené snippety). Skutečný Nette presenter potřebuje session, proto se nepoužívá.
  - `Fixtures/NetteControl.php` a `NettePresenter.php` používají trait se skutečnými třídami Nette; deklarace třídy ověří kompatibilitu signatur.

## Použití v ostatních balíčcích

- `application`: trait v `UI\Presenters\Presenter` a `UI\Components\Control`, `FlashMessage` v `Template::$flashes`.
- `datagrids`: trait v `Datagrid`, `FlashMessage` v `DatagridTemplate`.
- `framework`: `"flexsyscz/flash-messages": "^2.0"`, šablony vypisují `{$flash->message}`.
- Změna API se promítne do tří balíčků; při změně ověřit i je.

## Stav projektu

- Aktuální verze je **v2.1** (tag na `main`, vydaná 2026-12-14 přes PR #1), větev `release/2.1`. `branch-alias` `dev-main: 2.1-dev`. `framework` je zvednutý na `^2.1`.
- 2.1 obsahuje i změny rozbíjející zpětnou kompatibilitu, výslovně rozhodnuto uživatelem 2026-12-14: escapování zpráv (oprava XSS), nativní `created` bez Nextras, `name` → `caption`. Popsané v Upgrade notes v `CHANGELOG.md`.
- Body z analýzy z 2026-12-14 jsou hotové. Zbývá jen úklid větví: větev `v1.0` se jmenuje stejně jako tag `v1.0` (návrh: přejmenovat na `release/1.0`), větev `release/2.0` neexistuje.
- `application` a `datagrids` požadují `^2.0`, s 2.1 fungují; zvednout je, až budou potřebovat něco nového.
- Změny se dělají ve vlastní větvi a do `main` jdou přes pull request na GitHubu.

## Plán pro 3.0

- Odstranit deprecated `Message::$name`.
