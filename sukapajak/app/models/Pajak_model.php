<?php

class Pajak_model{
    private $dbh; // database handler
    private $stmt; // statement

    public function  __construct()
    {
         $dsn = 'mysql:host=localhost;dbname=phpmvc'; // data source name

         try{
            $this-> dbh = new PDO($dsn, 'root', '');
         } catch(PDOException $e){
            die($e->getMessage());
         }
    }

    public function getAllPajak(){
        $this->stmt = $this->dbh->prepare('SELECT * FROM bayar_pajak');
        $this->stmt->execute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
