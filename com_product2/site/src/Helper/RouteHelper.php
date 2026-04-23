<?php

/**
 * @package     Joomla.Site
 * @subpackage  com_product
 *
 * @copyright   (C) 2017 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace My\Component\Product\Site\Helper;

use Joomla\CMS\Categories\CategoryNode;
use Joomla\CMS\Language\Multilanguage;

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
 */
abstract class RouteHelper
{
    /**
     * Get the URL route for a product from a product ID, product category ID and language
     *
     * @param   integer  $id        The id of the product
     * @param   integer  $catid     The id of the product's category
     * @param   string   $language  The language code.
     *
     * @return  string  The link to the product
     *
     * @since   1.5
     */
    public static function getProductRoute($id, $catid, $language = null)
    {
        // Create the link
        $link = 'index.php?option=com_product&view=product&id=' . $id;

        if ($catid > 1) {
            $link .= '&catid=' . $catid;
        }

        if (!empty($language) && $language !== '*' && Multilanguage::isEnabled()) {
            $link .= '&lang=' . $language;
        }

        return $link;
    }

    /**
     * Get the URL route for a product category from a product category ID and language
     *
     * @param   mixed   $catid     The id of the product's category either an integer id or an instance of CategoryNode
     * @param   string  $language  The language code.
     *
     * @return  string  The link to the product
     *
     * @since   1.5
     */
    public static function getCategoryRoute($catid, $language = null)
    {
        if ($catid instanceof CategoryNode) {
            $id = $catid->id;
        } else {
            $id       = (int) $catid;
        }

        if ($id < 1) {
            $link = '';
        } else {
            // Create the link
            $link = 'index.php?option=com_product&view=category&id=' . $id;

            if (!empty($language) && $language !== '*' && Multilanguage::isEnabled()) {
                $link .= '&lang=' . $language;
            }
        }

        return $link;
    }
}
