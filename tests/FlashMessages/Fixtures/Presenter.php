<?php declare(strict_types=1);

namespace Tests\FlashMessages\Fixtures;


/**
 * Minimal stand-in for Nette\Application\UI\Presenter.
 */
abstract class Presenter extends Control
{
	public bool $ajax = false;


	public function getPresenter(bool $throw = true): static
	{
		return $this;
	}


	public function isAjax(): bool
	{
		return $this->ajax;
	}
}
