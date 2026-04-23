<?php

/**
 * @package     Joomla.Site
 * @subpackage  com_event
 *
 * @copyright   (C) 2006 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\String\PunycodeHelper;

/** @var \Joomla\Component\Event\Site\View\Event\HtmlView $this */
$icon = $this->params->get('event_icons') == 0;

/**
 * Marker_class: Class based on the selection of text, none, or icons
 * jicon-text, jicon-none, jicon-icon
 */
?>
<dl class="com-event__address event-address dl-horizontal">
    <?php
    if (
        ($this->params->get('address_check') > 0) &&
        ($this->item->address || $this->item->suburb  || $this->item->state || $this->item->country || $this->item->postcode)
    ) : ?>
        <dt>
            <?php if ($icon && !$this->params->get('marker_address')) : ?>
                <span class="icon-address" aria-hidden="true"></span>
            <?php elseif ($icon && $this->params->get('marker_address')) : ?>
                <span class="jicons-image">
                    <?php echo $this->params->get('marker_address'); ?>
                </span>
            <?php endif; ?>
            <span class="<?php echo $this->params->get('marker_class'); ?>"><?php echo Text::_('COM_EVENT_ADDRESS'); ?>: </span>
        </dt>

        <?php if ($this->item->address && $this->params->get('show_street_address')) : ?>
            <dd>
                <span class="event-street">
                    <?php echo nl2br($this->item->address, false); ?>
                </span>
            </dd>
        <?php endif; ?>

        <?php if ($this->item->suburb && $this->params->get('show_suburb')) : ?>
            <dd>
                <span class="event-suburb">
                    <?php echo $this->item->suburb; ?>
                </span>
            </dd>
        <?php endif; ?>
        <?php if ($this->item->state && $this->params->get('show_state')) : ?>
            <dd>
                <span class="event-state">
                    <?php echo $this->item->state; ?>
                </span>
            </dd>
        <?php endif; ?>
        <?php if ($this->item->postcode && $this->params->get('show_postcode')) : ?>
            <dd>
                <span class="event-postcode">
                    <?php echo $this->item->postcode; ?>
                </span>
            </dd>
        <?php endif; ?>
        <?php if ($this->item->country && $this->params->get('show_country')) : ?>
            <dd>
                <span class="event-country">
                    <?php echo $this->item->country; ?>
                </span>
            </dd>
        <?php endif; ?>
    <?php endif; ?>

<?php if ($this->item->email_to && $this->params->get('show_email')) : ?>
    <dt>
        <?php if ($icon && !$this->params->get('marker_email')) : ?>
            <span class="icon-envelope" aria-hidden="true"></span>
        <?php elseif ($icon && $this->params->get('marker_email')) : ?>
            <span class="jicons-icon">
                <?php echo $this->params->get('marker_email'); ?>
            </span>
        <?php endif; ?>
        <span class="<?php echo $this->params->get('marker_class'); ?>"><?php echo Text::_('COM_EVENT_EMAIL_LABEL'); ?>: </span>
    </dt>
    <dd>
        <span class="event-emailto">
            <?php echo $this->item->email_to; ?>
        </span>
    </dd>
<?php endif; ?>

<?php if ($this->item->telephone && $this->params->get('show_telephone')) : ?>
    <dt>
        <?php if ($icon && !$this->params->get('marker_telephone')) : ?>
            <span class="icon-phone" aria-hidden="true"></span>
        <?php elseif ($icon && $this->params->get('marker_telephone')) : ?>
            <span class="jicons-image">
                <?php echo $this->params->get('marker_telephone'); ?>
            </span>
        <?php endif; ?>
        <span class="<?php echo $this->params->get('marker_class'); ?>"><?php echo Text::_('COM_EVENT_TELEPHONE'); ?>: </span>
    </dt>
    <dd>
        <span class="event-telephone">
            <?php echo $this->item->telephone; ?>
        </span>
    </dd>
<?php endif; ?>
<?php if ($this->item->fax && $this->params->get('show_fax')) : ?>
    <dt>
        <?php if ($icon && !$this->params->get('marker_fax')) : ?>
            <span class="icon-fax" aria-hidden="true"></span>
        <?php elseif ($icon && $this->params->get('marker_fax')) : ?>
            <span class="jicons-image">
                <?php echo $this->params->get('marker_fax'); ?>
            </span>
        <?php endif; ?>
        <span class="<?php echo $this->params->get('marker_class'); ?>"><?php echo Text::_('COM_EVENT_FAX'); ?>: </span>
    </dt>
    <dd>
        <span class="event-fax">
            <?php echo $this->item->fax; ?>
        </span>
    </dd>
<?php endif; ?>
<?php if ($this->item->mobile && $this->params->get('show_mobile')) : ?>
    <dt>
        <?php if ($icon && !$this->params->get('marker_mobile')) : ?>
            <span class="icon-mobile" aria-hidden="true"></span>
        <?php elseif ($icon && $this->params->get('marker_mobile')) : ?>
            <span class="jicons-image">
                <?php echo $this->params->get('marker_mobile'); ?>
            </span>
        <?php endif; ?>
        <span class="<?php echo $this->params->get('marker_class'); ?>"><?php echo Text::_('COM_EVENT_MOBILE'); ?>: </span>
    </dt>
    <dd>
        <span class="event-mobile">
            <?php echo $this->item->mobile; ?>
        </span>
    </dd>
<?php endif; ?>
<?php if ($this->item->webpage && $this->params->get('show_webpage')) : ?>
    <dt>
        <?php if ($icon && !$this->params->get('marker_webpage')) : ?>
            <span class="icon-home" aria-hidden="true"></span>
        <?php elseif ($icon && $this->params->get('marker_webpage')) : ?>
            <span class="jicons-image">
                <?php echo $this->params->get('marker_webpage'); ?>
            </span>
        <?php endif; ?>
        <span class="<?php echo $this->params->get('marker_class'); ?>"><?php echo Text::_('COM_EVENT_WEBPAGE'); ?>: </span>
    </dt>
    <dd>
        <span class="event-webpage">
            <a href="<?php echo $this->item->webpage; ?>" target="_blank" rel="noopener noreferrer">
            <?php echo $this->escape(PunycodeHelper::urlToUTF8($this->item->webpage)); ?></a>
        </span>
    </dd>
<?php endif; ?>
</dl>
