<?php declare(strict_types=1);

namespace Flexsyscz\FlashMessages;

use Nette\HtmlStringable;


/**
 * Flash message with HTML text, Latte prints it without escaping.
 * The caller is responsible for escaping any untrusted input in the text.
 */
class HtmlMessage extends Message implements HtmlStringable
{
}
