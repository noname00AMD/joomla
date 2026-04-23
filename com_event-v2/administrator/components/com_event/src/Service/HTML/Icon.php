<?php

/**
 * @package     Joomla.Site
 * @subpackage  com_event
 *
 * @copyright   (C) 2020 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace My\Component\Event\Administrator\Service\HTML;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\User\UserFactoryAwareTrait;
use Joomla\CMS\User\UserFactoryInterface;
use Joomla\Component\Event\Site\Helper\RouteHelper;
use Joomla\Registry\Registry;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Content Component HTML Helper
 *
 * @since  4.0.0
 */
class Icon
{
    use UserFactoryAwareTrait;

    /**
     * Service constructor
     *
     * @param   UserFactoryInterface  $userFactory  The userFactory
     *
     * @since   4.0.0
     */
    public function __construct(UserFactoryInterface $userFactory)
    {
        $this->setUserFactory($userFactory);
    }

    /**
     * Method to generate a link to the create item page for the given category
     *
     * @param   object    $category  The category information
     * @param   Registry  $params    The item parameters
     * @param   array     $attribs   Optional attributes for the link
     *
     * @return  string  The HTML markup for the create item link
     *
     * @since  4.0.0
     */
    public function create($category, $params, $attribs = [])
    {
        $uri = Uri::getInstance();

        $url = 'index.php?option=com_event&task=event.add&return=' . base64_encode($uri) . '&id=0&catid=' . $category->id;

        $text = '';

        if ($params->get('show_icons')) {
            $text .= '<span class="icon-plus icon-fw" aria-hidden="true"></span>';
        }

        $text .= Text::_('COM_EVENT_NEW_EVENT');

        // Add the button classes to the attribs array
        if (isset($attribs['class'])) {
            $attribs['class'] .= ' btn btn-primary';
        } else {
            $attribs['class'] = 'btn btn-primary';
        }

        $button = HTMLHelper::_('link', Route::_($url), $text, $attribs);

        return $button;
    }

    /**
     * Display an edit icon for the event.
     *
     * This icon will not display in a popup window, nor if the event is trashed.
     * Edit access checks must be performed in the calling code.
     *
     * @param   object    $event  The event information
     * @param   Registry  $params   The item parameters
     * @param   array     $attribs  Optional attributes for the link
     * @param   boolean   $legacy   True to use legacy images, false to use icomoon based graphic
     *
     * @return  string   The HTML for the event edit icon.
     *
     * @since   4.0.0
     */
    public function edit($event, $params, $attribs = [], $legacy = false)
    {
        $user = Factory::getApplication()->getIdentity();
        $uri  = Uri::getInstance();

        // Ignore if in a popup window.
        if ($params && $params->get('popup')) {
            return '';
        }

        // Ignore if the state is negative (trashed).
        if ($event->published < 0) {
            return '';
        }

        // Show checked_out icon if the event is checked out by a different user
        if (
            property_exists($event, 'checked_out')
            && property_exists($event, 'checked_out_time')
            && !\is_null($event->checked_out)
            && $event->checked_out !== $user->id
        ) {
            $checkoutUser = $this->getUserFactory()->loadUserById($event->checked_out);
            $date         = HTMLHelper::_('date', $event->checked_out_time);
            $tooltip      = Text::sprintf('COM_EVENT_CHECKED_OUT_BY', $checkoutUser->name)
                . ' <br> ' . $date;

            $text = LayoutHelper::render('joomla.content.icons.edit_lock', ['event' => $event, 'tooltip' => $tooltip, 'legacy' => $legacy]);

            $attribs['aria-describedby'] = 'editevent-' . (int) $event->id;
            $output                      = HTMLHelper::_('link', '#', $text, $attribs);

            return $output;
        }

        $eventUrl = RouteHelper::getEventRoute($event->slug, $event->catid, $event->language);
        $url        = $eventUrl . '&task=event.edit&id=' . $event->id . '&return=' . base64_encode($uri);

        if ((int) $event->published === 0) {
            $tooltip = Text::_('COM_EVENT_EDIT_UNPUBLISHED_EVENT');
        } else {
            $tooltip = Text::_('COM_EVENT_EDIT_PUBLISHED_EVENT');
        }

        $nowDate = strtotime(Factory::getDate());
        $icon    = $event->published ? 'edit' : 'eye-slash';

        if (
            ($event->publish_up !== null && strtotime($event->publish_up) > $nowDate)
            || ($event->publish_down !== null && strtotime($event->publish_down) < $nowDate)
        ) {
            $icon = 'eye-slash';
        }

        $aria_described = 'editevent-' . (int) $event->id;

        $text = '<span class="icon-' . $icon . '" aria-hidden="true"></span>';
        $text .= Text::_('JGLOBAL_EDIT');
        $text .= '<div role="tooltip" id="' . $aria_described . '">' . $tooltip . '</div>';

        $attribs['aria-describedby'] = $aria_described;
        $output                      = HTMLHelper::_('link', Route::_($url), $text, $attribs);

        return $output;
    }
}
