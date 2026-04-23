<?php

use Joomla\CMS\Application\AdministratorApplication;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Filesystem\File;
use Joomla\Filesystem\Exception\FilesystemException;
use Joomla\CMS\Factory;
use Joomla\CMS\Log\Log;
use Joomla\CMS\Categories\Categories;
use Joomla\CMS\Extension\Service\Provider\CategoryFactory;
use Joomla\CMS\Categories\CategoryFactoryInterface;
use Joomla\CMS\Table\Category;
// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

return new class () implements ServiceProviderInterface {
  public function register(Container $container)
  {
    $container->registerServiceProvider(new CategoryFactory('\\My\\Component\\Product'));
    $container->set(
      InstallerScriptInterface::class,
      new class ($container->get(AdministratorApplication::class), $container->get(DatabaseInterface::class), $container->get(CategoryFactoryInterface::class)) implements InstallerScriptInterface {
      private AdministratorApplication $app;
      private DatabaseInterface $db;
      private CategoryFactoryInterface $categories;


      public function __construct(AdministratorApplication $app, DatabaseInterface $db, CategoryFactoryInterface $categories)
      {
        $this->app = $app;
        $this->db = $db;
        $this->categories = $categories;
      }

      public function install(InstallerAdapter $parent): bool
      {
        $db = $this->db;
        $categoryTable = new \Joomla\CMS\Table\Category($db);
        $categoryTable->setLocation(1,'last-child');
        $data = [
        'extension' => 'com_product', // Change to your component name
        'title' => 'Uncategorised',
        'path' => 'uncategorised',
        'alias' => 'uncategorised',
        'description' => '',
        'published' => 1,
        'level' => 1,
        'language' => '*',
        'parent_id' => 1,     // Root node
        'access' => 1,     // Public
        'params' => '{"category_layout":"","image":""}',
        'metadata' => '{"author":"","robots":""}',
        ];

        // 4. Check if it already exists to avoid duplicates
        $query = $db->getQuery(true)
          ->select($db->quoteName('id'))
          ->from($db->quoteName('#__categories'))
          ->where($db->quoteName('extension') . ' = ' . $db->quote('com_product'))
          ->where($db->quoteName('alias') . ' = ' . $db->quote('uncategorised'));

        $db->setQuery($query);

        if (!$db->loadResult()) {
          if ($categoryTable->save($data)) {
          }
        }
     




        $this->app->enqueueMessage('Successful installed.1');
        if (JDEBUG) {
          Log::add('my debug message', Log::DEBUG, 'my-extension-category');
        }
        return true;
      }

      public function update(InstallerAdapter $parent): bool
      {
        $this->app->enqueueMessage('Successful updated.');

        return true;
      }

      public function uninstall(InstallerAdapter $parent): bool
      {
        $this->app->enqueueMessage('Successful uninstalled.');

        return true;
      }

      public function preflight(string $type, InstallerAdapter $parent): bool
      {

      
        $this->app->enqueueMessage('Successful installed.11111111111111');


        return true;
      }

      public function postflight(string $type, InstallerAdapter $parent): bool
      {
       


        $this->deleteUnexistingFiles();

        return true;
      }

      private function deleteUnexistingFiles()
      {
        $files = [];  // overwrite this line with your files to delete

        if (empty($files)) {
          return;
        }

        foreach ($files as $file) {
          try {
            File::delete(JPATH_ROOT . $file);
          } catch (\FilesystemException $e) {
            echo Text::sprintf('FILES_JOOMLA_ERROR_FILE_FOLDER', $file) . '<br>';
          }
        }
      }
      }
    );
  }
};