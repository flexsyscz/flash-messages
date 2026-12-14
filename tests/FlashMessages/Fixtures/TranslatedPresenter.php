<?php declare(strict_types=1);

namespace Tests\FlashMessages\Fixtures;

use Flexsyscz\FlashMessages\FlashMessages;


final class TranslatedPresenter extends Presenter
{
	use FlashMessages;

	public function translate(string $message): string
	{
		return 'translated:' . $message;
	}
}
