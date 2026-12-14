<?php declare(strict_types=1);

namespace Flexsyscz\FlashMessages;

use stdClass;


/**
 * Shape of the items in the template variable $flashes, used for type hints only.
 */
abstract class FlashMessage extends stdClass
{
	public Message $message;
	public string $type;
}
