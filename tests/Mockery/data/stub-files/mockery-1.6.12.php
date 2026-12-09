<?php declare(strict_types = 1);

namespace StubFilesMockery1612;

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
	public function testStubbedMethods($mock): void
	{
		assertType('Mockery\\Expectation', $mock->shouldReceive('doFoo'));
		assertType('Mockery\\Expectation', $mock->shouldReceive(['doFoo' => 'foo']));
		assertType('Mockery\\Expectation', $mock->shouldNotReceive('doFoo'));
		assertType('Mockery\\MockInterface&StubFilesMockery1612\\Foo', $mock->makePartial());
		assertType('Mockery\\MockInterface&StubFilesMockery1612\\Foo', $mock->shouldAllowMockingProtectedMethods());
		assertType('Mockery\\Expectation', $mock->shouldHaveReceived('doFoo'));
		assertType('Mockery\\Expectation', $mock->shouldHaveReceived(null));
		assertType('Mockery\\Expectation', $mock->shouldNotHaveReceived('doFoo'));
	}

}
