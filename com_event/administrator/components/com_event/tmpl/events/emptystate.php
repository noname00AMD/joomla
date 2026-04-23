<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_event
 *
 * @copyright   (C) 2021 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Layout\LayoutHelper;

/** @var \Joomla\Component\Event\Administrator\View\Events\HtmlView $this */

$displayData = [
    'textPrefix' => 'COM_EVENT',
    'formURL'    => 'index.php?option=com_event',
    'helpURL'    => 'https://docs.joomla.org/Special:MyLanguage/Help5.x:Events',
    'icon'       => 'icon-address-book event',

    'controlFields' => $this->filterForm->renderControlFields(),
];

$user = $this->getCurrentUser();

if ($user->authorise('core.create', 'com_event') || count($user->getAuthorisedCategories('com_event', 'core.create')) > 0) {
    $displayData['createURL'] = 'index.php?option=com_event&task=event.add';
}

echo LayoutHelper::render('joomla.content.emptystate', $displayData);
