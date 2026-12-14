<?php declare(strict_types=1);

namespace Tests\FlashMessages;

use DateTimeImmutable;
use Flexsyscz\FlashMessages\HtmlMessage;
use Flexsyscz\FlashMessages\Message;
use Nette\HtmlStringable;
use Tester\Assert;
use Tester\TestCase;

require __DIR__ . '/../bootstrap.php';


/**
 * @testCase
 */
class MessageTest extends TestCase
{
	public function testMessage(): void
	{
		$message = new Message('Hello world!', 'Alert');

		Assert::same('Hello world!', $message->text);
		Assert::same('Alert', $message->caption);
		Assert::same('Alert', $message->name);
		Assert::same('Hello world!', (string) $message);
		Assert::same(DateTimeImmutable::class, $message->created::class);
	}


	public function testWithoutCaption(): void
	{
		$message = new Message('Hello world!');

		Assert::null($message->caption);
		Assert::null($message->name);
	}


	public function testEscaping(): void
	{
		// Latte escapes Stringable, but prints HtmlStringable as it is
		Assert::notContains(HtmlStringable::class, class_implements(Message::class));
		Assert::type(HtmlStringable::class, new HtmlMessage('<b>text</b>'));
		Assert::type(Message::class, new HtmlMessage('<b>text</b>'));
	}


	public function testSerialization(): void
	{
		$message = new HtmlMessage('Hello world!', 'Alert');
		$restored = unserialize(serialize($message));

		Assert::type(HtmlMessage::class, $restored);
		Assert::equal($message, $restored);
	}


	public function testUnserializeVersion20(): void
	{
		// version 2.0 stored properties created, text and name;
		// created was Nextras\Dbal\Utils\DateTimeImmutable, a descendant of DateTimeImmutable
		$serialized = sprintf(
			'O:%d:"%s":3:{s:7:"created";O:17:"DateTimeImmutable":3:{s:4:"date";s:26:"2025-01-09 10:00:00.000000";'
			. 's:13:"timezone_type";i:3;s:8:"timezone";s:13:"Europe/Prague";}s:4:"text";s:12:"Hello world!";s:4:"name";s:5:"Alert";}',
			strlen(Message::class),
			Message::class,
		);

		$restored = unserialize($serialized);

		Assert::type(Message::class, $restored);
		assert($restored instanceof Message);
		Assert::same('Hello world!', $restored->text);
		Assert::same('Alert', $restored->caption);
		Assert::same('Alert', $restored->name);
		Assert::same('2025-01-09 10:00:00', $restored->created->format('Y-m-d H:i:s'));
	}
}


(new MessageTest)->run();
