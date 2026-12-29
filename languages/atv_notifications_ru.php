<?php

$dictionary = array(
	'ATV_MESSAGE_TITLE' => 'Заголовок сообщения',
	'ATV_DURATION' => 'Длительность, секунд',
	'ATV_POSITION_BOTTOM_RIGHT' => 'Снизу справа',
	'ATV_POSITION_BOTTOM_LEFT' => 'Снизу слева',
	'ATV_POSITION_TOP_RIGHT' => 'Сверху справа',
	'ATV_POSITION_TOP_LEFT' => 'Сверху слева',
	'ATV_POSITION_CENTER' => 'По центру',
	'ATV_SIZE_SMALL' => 'Маленький',
	'ATV_SIZE_MEDIUM' => 'Средний',
	'ATV_SIZE_LARGE' => 'Большой',
	'ATV_SIZE_MAX' => 'Максимальный',
	'ATV_COLOR_GREY' => 'Серый',
	'ATV_COLOR_BLACK' => 'Чёрный',
	'ATV_COLOR_INDIGO' => 'Индиго',
	'ATV_COLOR_GREEN' => 'Зелёный',
	'ATV_COLOR_RED' => 'Красный',
	'ATV_COLOR_CYAN' => 'Голубой',
	'ATV_COLOR_TEAL' => 'Бирюзовый',
	'ATV_COLOR_AMBER' => 'Янтарный',
	'ATV_COLOR_PINK' => 'Розовый',
	'ATV_TRANSPARENCY' => 'Прозрачность',
	'ATV_TRANSPARENCY_DEFAULT' => 'По умолчанию',
	'ATV_NOTE' => 'Примечание:',
	'ATV_APP_REQUIRED' => '— приложение, которое должно быть запущено на AndroidTV',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
