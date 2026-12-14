<?php declare(strict_types=1);

namespace Flexsyscz\FlashMessages;

use stdClass;
use Stringable;


/**
 * For descendants of Nette\Application\UI\Control (presenters and components).
 * Messages and captions passed to the shortcuts are translated by $this->translate() if the method exists.
 */
trait FlashMessages
{
	/**
	 * @throws InvalidArgumentException if the message is not an instance of Message or the type is not valid
	 */
	public function flashMessage(
		string|stdClass|Stringable $message,
		string|MessageType $type = 'info',
	): stdClass
	{
		if (!$message instanceof Message) {
			throw new InvalidArgumentException(sprintf('Argument $message must be instance of %s.', Message::class));
		}

		$type = is_string($type) ? MessageType::tryFrom($type) : $type;
		if ($type === null) {
			throw new InvalidArgumentException(sprintf('Argument $type must be a value of %s.', MessageType::class));
		}

		$presenter = $this->getPresenter();
		if ($presenter->isAjax()) {
			$presenter->redrawControl('flashes');
			if ($this !== $presenter) {
				$this->redrawControl('flashes');
			}
		}

		return parent::flashMessage($message, $type->value);
	}


	public function flashInfo(string $message, ?string $caption = null): stdClass
	{
		return $this->flashTranslated(MessageType::Info, $message, $caption);
	}


	public function flashWarning(string $message, ?string $caption = null): stdClass
	{
		return $this->flashTranslated(MessageType::Warning, $message, $caption);
	}


	public function flashError(string $message, ?string $caption = null): stdClass
	{
		return $this->flashTranslated(MessageType::Error, $message, $caption);
	}


	public function flashSuccess(string $message, ?string $caption = null): stdClass
	{
		return $this->flashTranslated(MessageType::Success, $message, $caption);
	}


	private function flashTranslated(MessageType $type, string $message, ?string $caption): stdClass
	{
		if (method_exists($this, 'translate')) {
			$message = $this->translate($message);
			$caption = $caption !== null ? $this->translate($caption) : null;
		}

		return $this->flashMessage(new Message($message, $caption), $type);
	}
}
