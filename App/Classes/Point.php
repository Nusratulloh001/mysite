<?php


class Point {
	public readonly readonly_property | int $tizer_key;

	public static string $static_property = 'STATIC_PROPERTY';

	public int $x;

	public int | float $y;

	const MY_NAME = 'NUSRAT';

	public function __construct (int $x, int | float $y) {
		$this -> x = $x;
		$this -> y = $y;
		$this -> readonly_property = 'PHP';
	}

	public function getX () : int | float {
		return $this -> x;
	}

	public function getY () : int | float {
		return $this -> y;
	}

	public function setX (int $x /* Coordinate*/) : void {
		$this -> x = $x;
	}

	public function setY (int $y /* Coordinate*/) : void {
		$this -> y = $y;
	}

	public function calc () : int {
		return $this -> x * $this -> y;
	}	
}