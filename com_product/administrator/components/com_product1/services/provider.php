<?php

defined('_JEXEC') or die;
use Joomla\CMS\Association\AssociationExtensionInterface;
// use My\Component\Product\Administrator\Helper\AssociationsHelper;

use Joomla\CMS\Dispatcher\ComponentDispatcherFactoryInterface;
use Joomla\CMS\Extension\ComponentInterface;
use Joomla\CMS\Extension\Service\Provider\ComponentDispatcherFactory as ComponentDispatcherFactoryServiceProvider;
use Joomla\CMS\Extension\Service\Provider\CategoryFactory as CategoryFactorServiceProvider;
use Joomla\CMS\Extension\Service\Provider\MVCFactory as MVCFactoryServiceProvider;
use Joomla\CMS\Extension\Service\Provider\RouterFactory as RouterFactoryServiceProvider;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\CMS\Categories\CategoryFactoryInterface;
use Joomla\CMS\Component\Router\RouterFactoryInterface;
use My\Component\Product\Administrator\Extension\ProductComponent;
use Joomla\Database\DatabaseInterface;
use Joomla\CMS\HTML\Registry;


return new class() implements ServiceProviderInterface {
    
    public function register(Container $container): void 
    {
        // $container->set(AssociationExtensionInterface::class, new AssociationsHelper());
        $container->registerServiceProvider(new CategoryFactorServiceProvider('\\My\\Component\\Product'));
        $container->registerServiceProvider(new MVCFactoryServiceProvider('\\My\\Component\\Product'));
        $container->registerServiceProvider(new ComponentDispatcherFactoryServiceProvider('\\My\\Component\\Product'));
        $container->registerServiceProvider(new RouterFactoryServiceProvider('\\My\\Component\\Product'));
        $container->set(
            ComponentInterface::class,
            function (Container $container) {
                $component = new ProductComponent($container->get(ComponentDispatcherFactoryInterface::class));
                $component->setRegistry($container->get(Registry::class));
                $component->setMVCFactory($container->get(MVCFactoryInterface::class));
                $component->setCategoryFactory($container->get(CategoryFactoryInterface::class));
                $component->setAssociationExtension($container->get(AssociationExtensionInterface::class));
                $component->setRouterFactory($container->get(RouterFactoryInterface::class));

                return $component;
            }
        );
    }
};