<?php

/**
 * @license LGPLv3, http://opensource.org/licenses/LGPL-3.0
 * @copyright Aimeos (aimeos.org), 2026
 * @package MW
 * @subpackage View
 */


namespace Aimeos\Base\View\Helper\Markdown;


/**
 * View helper class for converting Markdown texts
 *
 * @package MW
 * @subpackage View
 */
class Standard
	extends \Aimeos\Base\View\Helper\Base
	implements \Aimeos\Base\View\Helper\Markdown\Iface
{
	/**
	 * Converts the Markdown text to HTML or plain text
	 *
	 * The returned HTML is safe for output because raw HTML in the Markdown text is escaped
	 * while the plain text isn't encoded and must be escaped depending on the output.
	 *
	 * @param string $text Markdown text
	 * @param bool $plain TRUE to return plain text, FALSE for HTML
	 * @return string Safe HTML or unencoded plain text
	 */
	public function transform( string $text, bool $plain = false ) : string
	{
		return $plain ? \Aimeos\MShop\Text\Markdown::text( $text ) : \Aimeos\MShop\Text\Markdown::html( $text );
	}
}
