Changelog
=========

2.1 (2026-12-14)
----------------

This minor version contains several changes breaking backward compatibility, decided deliberately to fix a security issue
and to drop the dependency on Nextras. Read the upgrade notes carefully.

**Upgrade notes**

- **Messages are escaped in Latte.** `Message` implements `Stringable` instead of `Nette\HtmlStringable`, so `{$flash->message}`
  no longer prints HTML. Use the new `HtmlMessage` for a message containing HTML and escape any untrusted input in it yourself.
- `Message::$created` is native `DateTimeImmutable`, previously `Nextras\Dbal\Utils\DateTimeImmutable`.
  The package does not depend on `nextras/orm` any more; require it in your application if you use it.
- The caption is `Message::$caption`. `Message::$name` still holds the same value, but it is deprecated and will be removed in 3.0.
  The constructor parameter `$name` is renamed to `$caption`, calls with the named argument `name:` have to be changed.
- An invalid `$type` passed to `flashMessage()` throws `Flexsyscz\FlashMessages\InvalidArgumentException` as documented,
  previously PHP's `ValueError`.
- Shortcuts `flashInfo()`, `flashWarning()`, `flashError()` and `flashSuccess()` translate the caption too, not only the message.
- Requires `nette/application` 3.2.3 or newer. PHP is limited to 8.1 - 8.4.
- Messages stored in the flash session by version 2.0 are restored after the upgrade.

**Added**

- `HtmlMessage` for messages containing HTML.
- `flashMessage()` accepts the type also as `MessageType`.
- Documentation and continuous integration.

**Changed**

- In AJAX requests, a component redraws its own snippet `flashes` too, not only the presenter's one.
- Dependencies: added `nette/application` (the trait always needed it), removed `nextras/orm`.
- PSR-4 autoloading.

**Fixed**

- Validation of the message type, see the upgrade notes.


2.0.1 (2025-06-13)
------------------

- PHP 8.4: explicitly nullable parameters `$caption`.


2.0 (2025-01-09)
----------------

- Initial version of the 2.x series.
