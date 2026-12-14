<?php declare(strict_types=1);

namespace Tests\FlashMessages;

use Flexsyscz\FlashMessages\HtmlMessage;
use Flexsyscz\FlashMessages\InvalidArgumentException;
use Flexsyscz\FlashMessages\Message;
use Flexsyscz\FlashMessages\MessageType;
use Nette\Application\UI\Control;
use Tester\Assert;
use Tester\TestCase;
use Tests\FlashMessages\Fixtures\DemoComponent;
use Tests\FlashMessages\Fixtures\DemoPresenter;
use Tests\FlashMessages\Fixtures\NetteControl;
use Tests\FlashMessages\Fixtures\NettePresenter;
use Tests\FlashMessages\Fixtures\TranslatedPresenter;

require __DIR__ . '/../bootstrap.php';


/**
 * @testCase
 */
class FlashMessagesTest extends TestCase
{
	public function testShortcuts(): void
	{
		$presenter = new DemoPresenter;

		$flashes = [
			MessageType::Info->value => $presenter->flashInfo('Info', 'Caption'),
			MessageType::Warning->value => $presenter->flashWarning('Warning'),
			MessageType::Error->value => $presenter->flashError('Error'),
			MessageType::Success->value => $presenter->flashSuccess('Success'),
		];

		foreach ($flashes as $type => $flash) {
			Assert::same($type, $flash->type);
			Assert::type(Message::class, $flash->message);
		}

		Assert::same('Info', $flashes['info']->message->text);
		Assert::same('Caption', $flashes['info']->message->caption);
		Assert::null($flashes['danger']->message->caption);
		Assert::count(4, $presenter->flashes);
	}


	public function testFlashMessage(): void
	{
		$presenter = new DemoPresenter;

		Assert::same('warning', $presenter->flashMessage(new Message('Text'), 'warning')->type);
		Assert::same('danger', $presenter->flashMessage(new Message('Text'), MessageType::Error)->type);
		Assert::same('info', $presenter->flashMessage(new HtmlMessage('<b>Text</b>'))->type);
	}


	public function testInvalidMessage(): void
	{
		$presenter = new DemoPresenter;

		Assert::exception(
			fn() => $presenter->flashMessage('Text'),
			InvalidArgumentException::class,
		);
		Assert::count(0, $presenter->flashes);
	}


	public function testInvalidType(): void
	{
		$presenter = new DemoPresenter;

		Assert::exception(
			fn() => $presenter->flashMessage(new Message('Text'), 'error'),
			InvalidArgumentException::class,
		);
		Assert::count(0, $presenter->flashes);
	}


	public function testTranslation(): void
	{
		$presenter = new TranslatedPresenter;

		$message = $presenter->flashSuccess('saved', 'title')->message;
		Assert::same('translated:saved', $message->text);
		Assert::same('translated:title', $message->caption);

		Assert::null($presenter->flashSuccess('saved')->message->caption);
	}


	public function testRedrawPresenter(): void
	{
		$presenter = new DemoPresenter;
		$presenter->flashInfo('Text');
		Assert::same([], $presenter->redrawn);

		$presenter->ajax = true;
		$presenter->flashInfo('Text');
		Assert::same(['flashes'], $presenter->redrawn);
	}


	public function testRedrawComponent(): void
	{
		$presenter = new DemoPresenter;
		$presenter->ajax = true;
		$component = new DemoComponent;
		$component->presenter = $presenter;

		$component->flashInfo('Text');

		Assert::same(['flashes'], $presenter->redrawn);
		Assert::same(['flashes'], $component->redrawn);
	}


	public function testNetteCompatibility(): void
	{
		// a fatal error is raised when loading the classes if the trait is not compatible with Nette
		Assert::true(class_exists(NettePresenter::class));
		Assert::true(class_exists(NetteControl::class));

		// Message is passed to the parent, Nette before 3.2.3 accepted only HtmlStringable
		$type = (new \ReflectionMethod(Control::class, 'flashMessage'))->getParameters()[0]->getType();
		Assert::match('%a%Stringable%a?%', (string) $type);
		Assert::notContains('HtmlStringable', (string) $type);
	}
}


(new FlashMessagesTest)->run();
