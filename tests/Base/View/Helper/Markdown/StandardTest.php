<?php

/**
 * @license LGPLv3, http://opensource.org/licenses/LGPL-3.0
 * @copyright Aimeos (aimeos.org), 2026
 */


namespace Aimeos\Base\View\Helper\Markdown;


class StandardTest extends \PHPUnit\Framework\TestCase
{
	private $object;


	protected function setUp() : void
	{
		$this->object = new \Aimeos\Base\View\Helper\Markdown\Standard( new \Aimeos\Base\View\Standard() );
	}


	protected function tearDown() : void
	{
		unset( $this->object );
	}


	public function testTransform()
	{
		$result = $this->object->transform( "**Bold** <script>alert(1)</script>" );

		$this->assertEquals( '<p><strong>Bold</strong> &lt;script&gt;alert(1)&lt;/script&gt;</p>', $result );
	}


	public function testTransformPlain()
	{
		$this->assertEquals( 'Title Bold', $this->object->transform( "# Title\n\n**Bold**", true ) );
	}
}
