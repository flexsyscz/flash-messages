<?php declare(strict_types=1);

namespace Flexsyscz\FlashMessages;


/**
 * Values correspond to Bootstrap contextual classes.
 */
enum MessageType: string
{
	case Info = 'info';
	case Warning = 'warning';
	case Error = 'danger';
	case Success = 'success';
}
