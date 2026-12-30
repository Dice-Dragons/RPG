<?php

declare(strict_types=1);

namespace cv6\RPG\EntityChooser;

use cv6\CustomFields\EntityChooser\AbstractHandler;
use XF\Mvc\Entity\Entity;

class Publisher extends AbstractHandler
{
	public function getTemplateData(Entity $record)
	{
		return (string)$record->title;
	}

	public function init()
	{
		parent::init();
		$this->method = [
			'all' => true,
			'exclude' => true,
			'select' => true,
		];
		$this->setActiveHandler(true);
	}
}
