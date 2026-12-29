<?php

$dictionary = array(
	'ATV_MESSAGE_TITLE' => 'Message title',
	'ATV_DURATION' => 'Duration, seconds',
	'ATV_POSITION_BOTTOM_RIGHT' => 'Bottom-Right',
	'ATV_POSITION_BOTTOM_LEFT' => 'Bottom-Left',
	'ATV_POSITION_TOP_RIGHT' => 'Top-Right',
	'ATV_POSITION_TOP_LEFT' => 'Top-Left',
	'ATV_POSITION_CENTER' => 'Center',
	'ATV_SIZE_SMALL' => 'Small',
	'ATV_SIZE_MEDIUM' => 'Medium',
	'ATV_SIZE_LARGE' => 'Large',
	'ATV_SIZE_MAX' => 'Max',
	'ATV_COLOR_GREY' => 'Grey',
	'ATV_COLOR_BLACK' => 'Black',
	'ATV_COLOR_INDIGO' => 'Indigo',
	'ATV_COLOR_GREEN' => 'Green',
	'ATV_COLOR_RED' => 'Red',
	'ATV_COLOR_CYAN' => 'Cyan',
	'ATV_COLOR_TEAL' => 'Teal',
	'ATV_COLOR_AMBER' => 'Amber',
	'ATV_COLOR_PINK' => 'Pink',
	'ATV_TRANSPARENCY' => 'Transparency',
	'ATV_TRANSPARENCY_DEFAULT' => 'Default',
	'ATV_NOTE' => 'Note:',
	'ATV_APP_REQUIRED' => 'app required to be running on AndroidTV',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
