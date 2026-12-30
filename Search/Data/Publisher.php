<?php

declare(strict_types=1);

namespace cv6\RPG\Search\Data;

use XF\Mvc\Entity\Entity;
use XF\Search\Data\AbstractData;
use XF\Search\IndexRecord;
use XF\Search\MetadataStructure;

class Publisher extends AbstractData
{
	public function getIndexData(Entity $entity)
	{
		/** @var \cv6\RPG\Entity\Publisher $entity */
		$index = IndexRecord::create('cv6_publisher', $entity->publisher_id, [
			'title' => (string)$entity->title,
			'message' => (string)$entity->description,
			'date' => \XF::$time,
			'user_id' => 0,
			'discussion_id' => 0,
			'metadata' => [],
		]);

		if (!$entity->active)
		{
			$index->setHidden();
		}

		return $index;
	}

	public function setupMetadataStructure(MetadataStructure $structure)
	{
	}

	public function getResultDate(Entity $entity)
	{
		return 0;
	}

	public function canViewContent(Entity $entity, &$error = null)
	{
		/** @var \cv6\RPG\Entity\Publisher $entity */
		return $entity->canView($error);
	}

	public function getTemplateData(Entity $entity, array $options = [])
	{
		return [
			'publisher' => $entity,
			'options' => $options,
		];
	}

	public function getGroupByType()
	{
		return 'cv6_publisher';
	}
}
