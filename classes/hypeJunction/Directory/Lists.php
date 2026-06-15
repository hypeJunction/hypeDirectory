<?php

namespace hypeJunction\Directory;

/**
 * Lists class.
 */
class Lists {

	/**
	 * Prepares members list
	 *
	 * @param \Elgg\Hook $hook "members:list"
	 * @return mixed
	 */
	public static function render(\Elgg\Hook $hook) {
		if ($hook->getValue()) {
			return;
		}

		$type = $hook->getType();
		if (\elgg_view_exists("members/listing/$type")) {
			return \elgg_view("members/listing/$type", $hook->getParams());
		}
	}
}
