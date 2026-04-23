 <?php
 use Joomla\CMS\Log\Log;
use Joomla\CMS\Factory;
 if (JDEBUG) {
            // whatever debugging code you want to run, e.g.
            Log::add('my debug message', Log::DEBUG, 'my-debug-category');
            Factory::getApplication()->enqueueMessage('Some debug string(s)' . $key);
        }