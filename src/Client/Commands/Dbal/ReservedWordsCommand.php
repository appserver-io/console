<?php

/**
 * AppserverIo\Console\Client\Commands\Dbal\ReservedWordsCommand
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
 *
 * PHP version 5
 *
 * @author    Tim Wagner <tw@appserver.io>
 * @copyright 2018 TechDivision GmbH <info@appserver.io>
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link      https://github.com/appserver-io/console
 * @link      http://www.appserver.io
 */

namespace AppserverIo\Console\Client\Commands\Dbal;

use AppserverIo\Console\Client\Commands\CommandTrait;
use AppserverIo\Console\Client\Utils\RemoteConnectionProvider;

/**
 * The command implementation to check if the current database contains identifiers that are reserved.
 *
 * @author    Tim Wagner <tw@appserver.io>
 * @copyright 2018 TechDivision GmbH <info@appserver.io>
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link      https://github.com/appserver-io/console
 * @link      http://www.appserver.io
 */
class ReservedWordsCommand extends \Doctrine\DBAL\Tools\Console\Command\ReservedWordsCommand
{

    /**
     * The trait with the basic command functionality.
     *
     * @var \AppserverIo\Console\Commands\CommandTrait
     */
    use CommandTrait;

    /**
     * The command name.
     *
     * @var string
     */
    const COMMAND = 'dbal';

    /**
     * Returns the arguments the constructor of the parent command needs.
     *
     * @return array The arguments
     */
    protected function getParentArguments()
    {
        return array(new RemoteConnectionProvider());
    }
}
