<?php

/**
 * AppserverIo\Console\Client\Utils\RemoteConnectionProvider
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

namespace AppserverIo\Console\Client\Utils;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Tools\Console\ConnectionProvider;

/**
 * The commands of the client are executed by the server, so there is no connection here.
 *
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link      https://github.com/appserver-io/console
 * @link      http://www.appserver.io
 */
class RemoteConnectionProvider implements ConnectionProvider
{

    /**
     * Returns the default connection.
     *
     * @return \Doctrine\DBAL\Connection The connection
     * @throws \LogicException Is always thrown
     */
    public function getDefaultConnection(): Connection
    {
        throw new \LogicException('The client has no database connection');
    }

    /**
     * Returns the connection with the passed name.
     *
     * @param string $name The name of the connection
     *
     * @return \Doctrine\DBAL\Connection The connection
     * @throws \LogicException Is always thrown
     */
    public function getConnection(string $name): Connection
    {
        return $this->getDefaultConnection();
    }
}
