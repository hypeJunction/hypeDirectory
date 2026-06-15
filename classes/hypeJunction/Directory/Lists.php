<?php

namespace hypeJunction\Directory;

/**
 * Lists class.
 */
class Lists {

	/**
	 * Prepares members list
	 *
	 * @param \Elgg\Event $event "members:list"
	 * @return mixed
	 */
	public static function render(\Elgg\Event $event) {
		if ($event->getValue()) {
			return;
		}

		$type = $event->getType();
		if (\elgg_view_exists("members/listing/$type")) {
			return \elgg_view("members/listing/$type", $event->getParams());
		}
	}
}
