<?php

namespace Core;

use PDO;

class Database
{
    public $statement;
    public PDO $connection;

    public function __construct($config)
    {

        $dsn = 'pgsql:' . http_build_query($config, '', ';');

        $this->connection = new PDO($dsn, 'postgres', '13seth20', [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }

    public function query($query, $params = [])
    {

        $this->statement = $this->connection->prepare($query);

        $this->statement->execute($params);

        return $this;
    }

    public function find()
    {
        return $this->statement->fetch();
    }

    public function findOrFail()
    {
        $result = $this->find();

        if (!$result) {
            abort(Response::FORBIDDEN);

        }
        return $result;
    }

    public function fetchAll()
    {
        return $this->statement->fetchAll();
    }

    public static function initializeDB()
    {
        return App::resolver(static::class);
    }
}

