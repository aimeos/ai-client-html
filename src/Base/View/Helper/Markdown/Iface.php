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
interface Iface extends \Aimeos\Base\View\Helper\Iface
{
	/**
	 * Converts the Markdown text to HTML or plain text
	 *
	 * @param string $text Markdown text
	 * @param bool $plain TRUE to return plain text, FALSE for HTML
	 * @return string Safe HTML or unencoded plain text
	 */
	public function transform( string $text, bool $plain = false ) : string;
}
