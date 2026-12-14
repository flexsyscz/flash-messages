Flexsys Flash Messages
======================

[![Tests](https://github.com/flexsyscz/flash-messages/actions/workflows/tests.yml/badge.svg)](https://github.com/flexsyscz/flash-messages/actions/workflows/tests.yml)

Typed flash messages with a caption for [Nette](https://nette.org) presenters and components.

See [CHANGELOG](CHANGELOG.md) for the list of changes.


Requirements
------------

- PHP 8.1 – 8.4
- `nette/application` 3.2.3 or newer


Installation
------------

```shell
composer require flexsyscz/flash-messages
```


Usage
-----

Use the trait in your base presenter or component:

```php
use Flexsyscz\FlashMessages\FlashMessages;

abstract class BasePresenter extends Nette\Application\UI\Presenter
{
	use FlashMessages;
}
```

and create messages by shortcuts with an optional caption:

```php
$this->flashSuccess('The article has been saved.', 'Done');
$this->flashInfo('…');
$this->flashWarning('…');
$this->flashError('…');
```

If the class has a method `translate()` (e.g. from `flexsyscz/localization`), the message and the caption are translated.

The general method `flashMessage()` accepts only an instance of `Message` and a type from `MessageType`
(`info`, `warning`, `danger`, `success`, the Bootstrap contextual classes), otherwise it throws `InvalidArgumentException`:

```php
use Flexsyscz\FlashMessages\Message;
use Flexsyscz\FlashMessages\MessageType;

$this->flashMessage(new Message('Text', 'Caption'), MessageType::Warning);
```

In AJAX requests the snippet `flashes` is redrawn in the presenter and in the component which created the message.


Templates
---------

Each item of `$flashes` has properties `message` (`Message` with `text`, `caption` and `created`) and `type`:

```latte
<div n:snippet="flashes">
	<div n:foreach="$flashes as $flash" n:class="alert, 'alert-' . $flash->type">
		<strong n:ifcontent>{$flash->message->caption}</strong>
		{$flash->message}
	</div>
</div>
```

Messages are escaped. For a message containing HTML use `HtmlMessage`, which Latte prints as it is.
Escape any untrusted input in it yourself:

```php
use Flexsyscz\FlashMessages\HtmlMessage;
use Nette\Utils\Html;

$this->flashMessage(new HtmlMessage(Html::el('a', $name)->href($url)->toHtml()));
```
