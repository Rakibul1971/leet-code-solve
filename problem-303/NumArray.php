<?php

class NumArray {

	private $prefix_sum = array();

	/**
	 * @param Integer[] $nums
	 */
	public function __construct( array $nums ) {

		$sum = 0;

		foreach ( $nums as $num ) {
			$sum += $num;

			$this->prefix_sum[] = $sum;
		}
	}

	/**
	 * @param  Integer $left
	 * @param  Integer $right
	 * @return Integer
	 */
	public function sumRange( int $left, int $right ): int {
		if ( $left === 0 ) {
			return $this->prefix_sum[ $right ];
		}

		return $this->prefix_sum[ $right ] - $this->prefix_sum[ $left - 1 ];
	}
}
