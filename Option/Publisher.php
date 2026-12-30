<?php

declare(strict_types=1);

namespace cv6\RPG\Option;

use cv6\Core\Option\Check as CoreOptionCheck;
use XF\Entity\Option;
use XF\Option\AbstractOption;

class Publisher extends AbstractOption
{
	public const PUBLISHER_VIEW_KEYS = ['grid', 'list'];

	public static function renderPublisherViews(Option $option, array $htmlParams): string
	{
		return static::getTemplate('admin:cv6_options_template_view_matrix', $option, $htmlParams, [
			'items' => [
				[
					'key' => 'grid',
					'label' => \XF::phrase('cv6_rpg_publisher_view_cards'),
				],
				[
					'key' => 'list',
					'label' => \XF::phrase('cv6_rpg_publisher_view_list'),
				],
			],
		]);
	}

	/**
	 * Validates and normalizes the publisher overview view matrix option.
	 *
	 * @param mixed $value
	 * @param Option $option
	 * @param string $optionId
	 */
	public static function verifyPublisherViews(&$value, Option $option, $optionId = ''): bool
	{
		return CoreOptionCheck::verifyViewMatrix(
			$value,
			$option,
			(string)$optionId,
			self::PUBLISHER_VIEW_KEYS
		);
	}
}
