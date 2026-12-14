<?php declare(strict_types=1);

namespace Tests\FlashMessages\Fixtures;

use stdClass;
use Stringable;


/**
 * Minimal stand-in for Nette\Application\UI\Control, records flash messages and redrawn snippets.
 */
abstract class Control
{
	/** @var list<stdClass> */
	public array $flashes = [];

	/** @var list<string|null> */
	public array $redrawn = [];

	public ?Presenter $presenter = null;


	public function getPresenter(bool $throw = true): Presenter
	{
		return $this->presenter ?? throw new \LogicException('Component is not attached to a presenter.');
	}


	public function redrawControl(?string $snippet = null, bool $redraw = true): void
	{
		$this->redrawn[] = $snippet;
	}


	public function flashMessage(string|stdClass|Stringable $message, string $type = 'info'): stdClass
	{
		$flash = $message instanceof stdClass ? $message : (object) [
			'message' => $message,
			'type' => $type,
		];
		$this->flashes[] = $flash;
		return $flash;
	}
}
