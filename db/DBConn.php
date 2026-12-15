<?php
// Database connection using the same simple class pattern from Lab 4.
class DBConn
{
    private $host = 'localhost';
    private $username = 'root';
    private $password = '';
    private $database = 'job_portal';

    public function connect()
    {
        mysqli_report(MYSQLI_REPORT_OFF);
        $connection = new mysqli($this->host, $this->username, $this->password, $this->database);
        if ($connection->connect_error) {
            throw new Exception('Could not connect to MySQL. Check XAMPP MySQL and db/DBConn.php settings.');
        }
        $connection->set_charset('utf8mb4');
        return $connection;
    }
}
