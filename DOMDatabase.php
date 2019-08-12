<?php

class DOMDatabase {

    // database handler
    private $pdo;
    // is connection established?
    private $isConnected = FALSE;
    // configuration array
    private $configuration = array();
    // error handler
    private $error = '';
    // lastID
    private $lastID = '';

    /**
     * Create a new database connection.
     * 
     * @param {string} host: The database host address
     * @param {string} database: The database name
     * @param {string} username: The username to connect to the database
     * @param {string} password: The password to connect to the database
     */
    public function __construct($host, $database, $username, $password) {

        // Keep the configuration in memory
        $this->configuration = array(
            'host' => $host,
            'database' => $database,
            'username' => $username,
            'password' => $password
        );
    }

    /**
    * Is object connected to a database.
    * @return {bool} TRUE if connected.
    */
    public function IsConnected() {

        return $this->isConnected;
    }
    
    /**
    * @return {string} last PDOException.
    */
    public function lastError() {

        return $this->error;
    }

    public function connect() {

        try {
            $this->pdo = new PDO('mysql:'
                    .'dbname='.$this->configuration['database']
                    .';host='.$this->configuration['host']
                    .';charset=UTF8',
                    $this->configuration['username'],
                    $this->configuration['password']
            );
            $this->isConnected = TRUE;
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
        }

        return $this->isConnected;
    }

    public function query($query,$params = array()) {
        
        $return = array(); // build return array
        try {
            if (!$this->IsConnected()) { $this->connect(); }

            if ($this->pdo == NULL) {
                throw new PDOException('Can\'t connect to database.');
            }

            $sth = $this->pdo->prepare($query);
            foreach ($params as $key => &$val) {

                $sth->bindParam($key, $val);
            }

            $sth->execute();

            $this->lastID = $this->pdo->lastInsertId();

            //fetch results
            if (is_object($sth)) {

                $return = $sth->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
        }

        return $return;
    }

    public function getLastID(){

        return $this->lastID;
    }
}