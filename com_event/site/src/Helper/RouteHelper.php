<?php

/**
 * @package     Joomla.Site
 * @subpackage  com_event
 *
 * @copyright   (C) 2017 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace My\Component\Event\Site\Helper;

use Joomla\CMS\Categories\CategoryNode;
use Joomla\CMS\Language\Multilanguage;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Event Component Route Helper
 *
 * @static
 * @package     Joomla.Site
 * @subpackage  com_event
 * @since       1.5
 */
abstract class RouteHelper
{
    /**
     * Get the URL route for a event from a event ID, event category ID and language
     *
     * @param   integer  $id        The id of the event
     * @param   integer  $catid     The id of the event's category
     * @param   string   $language  The language code.
     *
     * @return  string  The link to the event
     *
     * @since   1.5
     */
    public static function getEventRoute($id, $catid, $language = null)
    {
        // Create the link
        $link = 'index.php?option=com_event&view=event&id=' . $id;

        if ($catid > 1) {
            $link .= '&catid=' . $catid;
        }

        if (!empty($language) && $language !== '*' && Multilanguage::isEnabled()) {
            $link .= '&lang=' . $language;
        }

        return $link;
    }

    /**
     * Get the URL route for a event category from a event category ID and language
     *
     * @param   mixed   $catid     The id of the event's category either an integer id or an instance of CategoryNode
     * @param   string  $language  The language code.
     *
     * @return  string  The link to the event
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
            $link = 'index.php?option=com_event&view=category&id=' . $id;

            if (!empty($language) && $language !== '*' && Multilanguage::isEnabled()) {
                $link .= '&lang=' . $language;
            }
        }

        return $link;
    }
}
