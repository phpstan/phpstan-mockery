<?php declare(strict_types = 1);

namespace StubFilesMockery1613;

use Mockery\MockInterface;
use function PHPStan\Testing\assertType;

class Foo
{

	public function doFoo(): string
	{
		return '';
	}

}

class FooTest
{

	/**
	 * @param MockInterface&Foo $mock
	 */
	public function testMockeryReturnTypes($mock): void
	{
		assertType('Mockery\\Expectation', $mock->shouldReceive('doFoo'));
		assertType('Mockery\\Expectation', $mock->shouldReceive(['doFoo' => 'foo']));
		assertType('Mockery\\HigherOrderMessage', $mock->shouldReceive());
		assertType('Mockery\\Expectation', $mock->shouldNotReceive('doFoo'));
		assertType('Mockery\\MockInterface&StubFilesMockery1613\\Foo', $mock->makePartial());
		assertType('Mockery\\MockInterface&StubFilesMockery1613\\Foo', $mock->shouldAllowMockingProtectedMethods());
		assertType('Mockery\\VerificationDirector', $mock->shouldHaveReceived('doFoo'));
		assertType('Mockery\\HigherOrderMessage', $mock->shouldHaveReceived(null));
		assertType('Mockery\\HigherOrderMessage', $mock->shouldNotHaveReceived(null));
	}

}
