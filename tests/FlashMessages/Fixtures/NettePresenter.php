<?php declare(strict_types=1);

namespace Tests\FlashMessages\Fixtures;

use Flexsyscz\FlashMessages\FlashMessages;
use Nette\Application\UI\Presenter;


/**
 * Declaring the class checks that the trait is compatible with the real Nette Presenter.
 */
final class NettePresenter extends Presenter
{
	use FlashMessages;
}
