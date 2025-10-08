<?php

namespace Skynettechnologies\AllinOneAccessibility;

/**
 * Event callbacks for views
 *
 * @since 5.0
 * @internal
 */
class Views {


	/**
	 * Sets the toolbar config if configured
	 *
	 * @param \Elgg\Event $event 'elgg.data', 'page'
	 *
	 * @return array
	 */
	public static function setToolbarConfig(\Elgg\Event $event) {
		$result = $event->getValue();

		$cleanup = function(string $text) {
			$buttons = explode(',', trim($text));

			$buttons = array_map(function($val) {
				return trim(trim($val), "'\"");
			}, $buttons);

			return array_values(array_filter($buttons));
		};

		$result['allinoneaccessibility'] = [
			'toolbar_default' => $cleanup((string) elgg_get_plugin_setting('toolbar_default', 'allinoneaccessibility')) ?: null,
			'toolbar_simple' => $cleanup((string) elgg_get_plugin_setting('toolbar_simple', 'allinoneaccessibility')) ?: null,
		];

		return $result;
	}

	/**
	 * Changes mention value based on config setting
	 *
	 * @param \Elgg\Event $event 'to:object', 'entity'
	 *
	 * @return array
	 */
	public static function changeToObjectForLivesearch(\Elgg\Event $event) {
		if (get_input('source') !== 'allinoneaccessibility_mentions') {
			return;
		}

		if (elgg_get_config('mentions_display_format') !== 'username') {
			// default name is already fine
			return;
		}

		$user = $event->getEntityParam();
		if (!$user instanceof \ElggUser) {
			return;
		}

		$result = $event->getValue();
		$result->name = "@{$user->username}";

		return $result;
	}



}
