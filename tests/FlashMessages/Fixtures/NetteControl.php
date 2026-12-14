<?php declare(strict_types=1);

namespace Tests\FlashMessages\Fixtures;

use Flexsyscz\FlashMessages\FlashMessages;
use Nette\Application\UI\Control;


/**
 * Declaring the class checks that the trait is compatible with the real Nette Control.
 */
final class NetteControl extends Control
{
	use FlashMessages;
}
