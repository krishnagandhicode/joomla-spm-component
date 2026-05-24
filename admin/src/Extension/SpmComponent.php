<?php

namespace Piedpiper\Component\Spm\Administrator\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Extension\BootableExtensionInterface;
use Joomla\CMS\Extension\MVCComponent;
use Psr\Container\ContainerInterface;

use Joomla\Database\DatabaseInterface;

class SpmComponent extends MVCComponent implements BootableExtensionInterface
{
// Create an empty slot to hold the Database connection
private DatabaseInterface $db;

// the Setter function (The open window for injection)
public function setDatabase(DatabaseInterface $db): void
{
    $this->db = $db;
}

public function boot(ContainerInterface $container)
    {
        
    }
}