<?php

class Solution {

	public $allSubarrays = array();

	/**
	 * @param  Integer[] $nums
	 * @return Integer
	 */
	public function findMaxLength( $nums ) {

		$arr_length = count( $nums );

		for ( $i = 0; $i < $arr_length; $i++ ) {

			$subarray = array();

			for ( $j = $i; $j < $arr_length; $j++ ) {

				$subarray[] = $nums[ $j ];

				$this->allSubarrays[] = $subarray;
			}
		}

		$one_val = 0;

		foreach ( $this->allSubarrays as $arr ) {
			$one_label_count = array_count_values( $arr );

			if ( isset( $one_label_count[1], $one_label_count[0] ) ) {
				if ( $one_label_count[1] === $one_label_count[0] ) {
					$arr_length = count( $arr );
					if ( $arr_length > $one_val ) {
						$one_val = $arr_length;
					}
				}
			}
		}

		return $one_val;
	}
}

// PROBLEM WITH THIS APPROACH:
// We are generating and storing ALL possible subarrays.
// For an array of length n, number of subarrays = n * (n + 1) / 2.
// When n can be up to 100,000 (10^5), this becomes ~5,000,000,000 subarrays.
// Storing billions of arrays causes massive memory usage → Out of Memory error.
// This solution is O(n^2) in space and O(n^3) in time, which is not feasible.
// Instead, we should avoid building subarrays and use a prefix sum + hashmap approach (O(n)).


