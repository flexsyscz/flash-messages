<?php declare(strict_types=1);

namespace Flexsyscz\FlashMessages;

use DateTimeImmutable;
use Stringable;


/**
 * Plain text flash message, Latte escapes it. Use HtmlMessage for a message containing HTML.
 */
class Message implements Stringable
{
	public readonly DateTimeImmutable $created;

	/** @deprecated use $caption */
	public readonly ?string $name;


	public function __construct(
		public readonly string $text,
		public readonly ?string $caption = null,
	) {
		$this->name = $caption;
		$this->created = new DateTimeImmutable;
	}


	public function __toString(): string
	{
		return $this->text;
	}


	/**
	 * Restores also messages serialized by version 2.0 (stored in the flash session before an upgrade).
	 * @param array<mixed> $data
	 */
	public function __unserialize(array $data): void
	{
		$text = $data['text'] ?? '';
		$caption = $data['caption'] ?? $data['name'] ?? null;
		$created = $data['created'] ?? null;

		$this->text = is_string($text) ? $text : '';
		$this->caption = is_string($caption) ? $caption : null;
		$this->name = $this->caption;
		$this->created = $created instanceof \DateTimeInterface
			? DateTimeImmutable::createFromInterface($created)
			: new DateTimeImmutable;
	}
}
