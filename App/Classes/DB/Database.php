<?php



namespace App\Classes\DB;


use PDO;


class Database {
	protected $pdo;

	public function __construct () {
		try {

			$dns = "mysql:host={$_ENV['DB_HOST']};db_name={$_ENV['DB_NAME']};charset=utf8";

			$this -> pdo = new PDO($dns, $_ENV['DB_USER'], $_ENV['DB_PASSWORD']);

			$this -> pdo -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

		} catch (PDOException $e) {
			echo "ERROR! Connection failed: " . $e -> getMessage();
		}

		return $this -> pdo;
	}
}