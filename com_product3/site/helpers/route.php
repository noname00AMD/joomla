<?php

/**
 * @package     My.Site
 * @subpackage  com_product
 *
 * @copyright   (C) 2009 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 *
 * @phpcs:disable PSR1.Classes.ClassDeclaration.MissingNamespace
 */

use My\Component\Product\Site\Helper\RouteHelper;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Product Component Route Helper
 *
 * @static
 * @package     Joomla.Site
 * @subpackage  com_product
 * @since       1.5
 *
 * @deprecated  4.3 will be removed in 7.0
 *              Use \My\Component\Product\Site\Helper\RouteHelper instead
 *              Example: RouteHelper::method();
 */
abstract class ProductHelperRoute extends RouteHelper
{
}
