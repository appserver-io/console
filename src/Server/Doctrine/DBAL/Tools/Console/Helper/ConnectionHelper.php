<?php

/**
 * AppserverIo\Console\Server\Doctrine\DBAL\Tools\Console\Helper\ConnectionHelper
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

namespace AppserverIo\Console\Server\Doctrine\DBAL\Tools\Console\Helper;

/**
 * A utility class for the DI service keys.
 *
 * @author    Tim Wagner <tw@appserver.io>
 * @copyright 2018 TechDivision GmbH <info@appserver.io>
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link      https://github.com/appserver-io/console
 * @link      http://www.appserver.io
 */
class ConnectionHelper extends \Symfony\Component\Console\Helper\Helper
{

    /**
     * The database connection.
     *
     * @var \Doctrine\DBAL\Connection
     */
    protected $connection;

    /**
     * Initializes the helper with the passed connection.
     *
     * @param \Doctrine\DBAL\Connection $connection The database connection
     */
    public function __construct(\Doctrine\DBAL\Connection $connection)
    {
        $this->connection = $connection;
    }

    /**
     * Returns the database connection.
     *
     * @return \Doctrine\DBAL\Connection The connection
     */
    public function getConnection()
    {
        return $this->connection;
    }


    /**
     * Returns the canonical name of this helper.
     *
     * @return string The canonical name
     * @see \Doctrine\DBAL\Tools\Console\Helper\ConnectionHelper::getName()
     */
    public function getName(): string
    {
        return 'db';
    }
}
