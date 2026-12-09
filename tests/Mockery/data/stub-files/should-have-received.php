<?php declare(strict_types = 1);

namespace StubFilesShouldHaveReceived;

use Mockery\MockInterface;

class Foo
{

	public function doFoo(): void
	{
	}

}

class FooTest
{

	/**
	 * @param MockInterface&Foo $spy
	 */
	public function testShouldHaveReceived($spy): void
	{
		$spy->shouldHaveReceived(null);
		$spy->shouldNotHaveReceived(null);
	}

}
