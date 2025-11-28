<?php
include_once("MyConnection.php");

class ConfigFactory
{
    private $connection;

    public function __construct()
    {
        $config = parse_ini_file("config/db_config.ini");

        $this->connection = new MyConnection(
            $config["server"],
            $config["user"],
            $config["pass"],
            $config["database"]
        );

    }

    public function getConnection()
    {
        return $this->connection;
    }

}