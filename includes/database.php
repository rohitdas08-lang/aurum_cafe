<?php

declare(strict_types=1);

/**
 * =========================================================
 * AURUM CAFE
 * ENTERPRISE DATABASE CONNECTION ARCHITECTURE
 * =========================================================
 *
 * FILE:
 * /includes/database.php
 *
 * PURPOSE:
 * Production-grade secure PDO database layer
 * for Aurum Cafe platform.
 *
 * FEATURES:
 * - Singleton PDO connection
 * - Secure database architecture
 * - Exception handling
 * - UTF8MB4 support
 * - Reusable global connection
 * - SQL injection prevention
 * - XAMPP localhost compatible
 * =========================================================
 */

final class Database
{
    /**
     * =====================================================
     * SINGLETON INSTANCE
     * =====================================================
     */
    private static ?Database $instance = null;

    /**
     * =====================================================
     * PDO CONNECTION
     * =====================================================
     */
    private ?PDO $connection = null;

    /**
     * =====================================================
     * DATABASE CONFIGURATION
     * =====================================================
     */
    private string $host;
    private string $database;
    private string $username;
    private string $password;
    private string $charset;

    /**
     * =====================================================
     * PRIVATE CONSTRUCTOR
     * =====================================================
     */
    private function __construct()
    {
        /**
         * =================================================
         * LOAD CONFIGURATION
         * =================================================
         */

        $this->host     = defined('DB_HOST')
            ? DB_HOST
            : '127.0.0.1';

        $this->database = defined('DB_NAME')
            ? DB_NAME
            : 'aurum_cafe';

        $this->username = defined('DB_USER')
            ? DB_USER
            : 'root';

        $this->password = defined('DB_PASS')
            ? DB_PASS
            : '';

        $this->charset  = 'utf8mb4';

        /**
         * =================================================
         * CREATE CONNECTION
         * =================================================
         */

        $this->connect();
    }

    /**
     * =====================================================
     * GET SINGLETON INSTANCE
     * =====================================================
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {

            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * =====================================================
     * CREATE SECURE PDO CONNECTION
     * =====================================================
     */
    private function connect(): void
    {
        try {

            /**
             * =============================================
             * DSN
             * =============================================
             */

            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                $this->host,
                $this->database,
                $this->charset
            );

            /**
             * =============================================
             * SECURE PDO OPTIONS
             * =============================================
             */

            $options = [

                PDO::ATTR_ERRMODE =>
                    PDO::ERRMODE_EXCEPTION,

                PDO::ATTR_DEFAULT_FETCH_MODE =>
                    PDO::FETCH_ASSOC,

                PDO::ATTR_EMULATE_PREPARES =>
                    false,

                PDO::ATTR_PERSISTENT =>
                    false,

                PDO::MYSQL_ATTR_INIT_COMMAND =>
                    "SET NAMES utf8mb4",

                PDO::ATTR_TIMEOUT =>
                    5
            ];

            /**
             * =============================================
             * CREATE PDO INSTANCE
             * =============================================
             */

            $this->connection = new PDO(
                $dsn,
                $this->username,
                $this->password,
                $options
            );

        } catch (PDOException $exception) {

            /**
             * =============================================
             * SAFE ERROR LOGGING
             * =============================================
             */

            error_log(
                '[DATABASE CONNECTION ERROR] ' .
                $exception->getMessage()
            );

            /**
             * =============================================
             * SAFE USER ERROR
             * =============================================
             */

            throw new RuntimeException(
                'Database connection unavailable.'
            );
        }
    }

    /**
     * =====================================================
     * RETURN PDO CONNECTION
     * =====================================================
     */
    public function getConnection(): PDO
    {
        /**
         * =============================================
         * RECONNECT IF LOST
         * =============================================
         */

        if ($this->connection === null) {

            $this->connect();
        }

        return $this->connection;
    }

    /**
     * =====================================================
     * PREVENT CLONING
     * =====================================================
     */
    private function __clone()
    {
    }

    /**
     * =====================================================
     * PREVENT UNSERIALIZATION
     * =====================================================
     */
    public function __wakeup()
    {
        throw new RuntimeException(
            'Cannot unserialize singleton.'
        );
    }
}

/**
 * =========================================================
 * GLOBAL DATABASE HELPER
 * =========================================================
 *
 * USAGE:
 * $pdo = db();
 * =========================================================
 */

function db(): PDO
{
    return Database::getInstance()->getConnection();
}