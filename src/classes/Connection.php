<?php



class Connection {
	protected $pdo;

	public function __construct () {
		try {
			$configs = require __DIR__ . '/../../configs/config.php';

			$conf = $configs['db'];

			$dns = "mysql:host={$conf['host']};db_name={$conf['dbname']};charset=utf8";

			$this -> pdo = new PDO($dns, $conf['user'], $conf['password']);

			$this -> pdo -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

		} catch (PDOException $e) {
			echo "ERROR! Connection failed: " . $e -> getMessage();
		}

		return $this -> pdo;
	}
}