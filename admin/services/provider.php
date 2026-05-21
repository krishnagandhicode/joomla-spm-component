<?php

defined('_JEXEC') or die;

use Joomla\CMS\Dispatcher\ComponentDispatcherFactoryInterface;
use Joomla\CMS\Extension\ComponentInterface;
use Joomla\CMS\Extension\Service\Provider\ComponentDispatcherFactory;
use Joomla\CMS\Extension\Service\Provider\MVCFactory;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\Database\DatabaseInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Piedpiper\Component\Spm\Administrator\Extension\SpmComponent;

return new class implements ServiceProviderInterface
{
    public function register(Container $container)
    {
        $container->registerServiceProvider(new MVCFactory('\\Piedpiper\\Component\\Spm'));
        $container->registerServiceProvider(new ComponentDispatcherFactory('\\Piedpiper\\Component\\Spm'));

        // $container->registerServiceProvider(new DatabaseInterface()); // Other global tools already in the container: The current User, the Session, the Mailer, the Language translator.

        $container->set(
            ComponentInterface::class,
            function (Container $container) // closure
            {
                $component = new SpmComponent($container->get(ComponentDispatcherFactoryInterface::class)); // Constructor Injection
                $component->setMVCFactory($container->get(MVCFactoryInterface::class)); // Setter Injection
                $component->setDatabase($container->get(DatabaseInterface::class)); // Grab the master DB from the container and inject it into our component (Setter Injection)

                return $component;
            }
        );
    }
};

//If it is a coree joomla feature that the whole website uses (line Database, User, Session), it is already in the Container. we can get it using get() directly.
//If it is a tool specifically responsible for building or routing your component's files, we  must register() it first so it knows the namespace.