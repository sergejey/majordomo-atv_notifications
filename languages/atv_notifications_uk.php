<?php

$dictionary = array(
	'ATV_MESSAGE_TITLE' => 'Заголовок повідомлення',
	'ATV_DURATION' => 'Тривалість, секунд',
	'ATV_POSITION_BOTTOM_RIGHT' => 'Знизу праворуч',
	'ATV_POSITION_BOTTOM_LEFT' => 'Знизу ліворуч',
	'ATV_POSITION_TOP_RIGHT' => 'Зверху праворуч',
	'ATV_POSITION_TOP_LEFT' => 'Зверху ліворуч',
	'ATV_POSITION_CENTER' => 'По центру',
	'ATV_SIZE_SMALL' => 'Малий',
	'ATV_SIZE_MEDIUM' => 'Середній',
	'ATV_SIZE_LARGE' => 'Великий',
	'ATV_SIZE_MAX' => 'Максимальний',
	'ATV_COLOR_GREY' => 'Сірий',
	'ATV_COLOR_BLACK' => 'Чорний',
	'ATV_COLOR_INDIGO' => 'Індиго',
	'ATV_COLOR_GREEN' => 'Зелений',
	'ATV_COLOR_RED' => 'Червоний',
	'ATV_COLOR_CYAN' => 'Блакитний',
	'ATV_COLOR_TEAL' => 'Бірюзовий',
	'ATV_COLOR_AMBER' => 'Бурштиновий',
	'ATV_COLOR_PINK' => 'Рожевий',
	'ATV_TRANSPARENCY' => 'Прозорість',
	'ATV_TRANSPARENCY_DEFAULT' => 'За замовчуванням',
	'ATV_NOTE' => 'Примітка:',
	'ATV_APP_REQUIRED' => '— застосунок, який має бути запущений на AndroidTV',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
