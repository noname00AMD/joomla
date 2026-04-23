<?php

/**
 * @package     My.Administrator
 * @subpackage  com_product
 *
 * @copyright   (C) 2021 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Layout\LayoutHelper;

/** @var \My\Component\Product\Administrator\View\Products\HtmlView $this */

$displayData = [
    'textPrefix' => 'COM_PRODUCT',
    'formURL'    => 'index.php?option=com_product',
    'helpURL'    => 'https://docs.joomla.org/Special:MyLanguage/Help5.x:Products',
    'icon'       => 'icon-address-book product',

    'controlFields' => $this->filterForm->renderControlFields(),
];

$user = $this->getCurrentUser();

if ($user->authorise('core.create', 'com_product') || count($user->getAuthorisedCategories('com_product', 'core.create')) > 0) {
    $displayData['createURL'] = 'index.php?option=com_product&task=product.add';
}

echo LayoutHelper::render('joomla.content.emptystate', $displayData);
