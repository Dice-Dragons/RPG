<?php

declare(strict_types=1);

namespace cv6\RPG\AdminSearch;

use XF\AdminSearch\AbstractHandler;
use XF\Mvc\Entity\Entity;

class Publisher extends AbstractHandler
{
	public function getDisplayOrder()
	{
		return 60;
	}

	public function search($text, $limit, array $previousMatchIds = [])
	{
		$finder = $this->app->finder('cv6\RPG:Publisher');

		$conditions = [
			['title', 'like', $finder->escapeLike($text, '%?%')],
		];
		if ($previousMatchIds)
		{
			$conditions[] = ['publisher_id', $previousMatchIds];
		}

		$finder
			->where($conditions)
			->limit($limit);

		return $finder->fetch();
	}

	public function getTemplateData(Entity $record)
	{
		/** @var \XF\Mvc\Router $router */
		$router = $this->app->container('router.admin');

		return [
			'link' => $router->buildLink('rpg/publisher/edit', $record),
			'title' => $record->title,
		];
	}

	public function isSearchable()
	{
		$visitor = \XF::visitor();
		return ($visitor->hasAdminPermission('cv6ManageRpg') || $visitor->hasAdminPermission('cv6ManagePublisher'))
			&& \XF::options()->cv6RpgEnablePublisher;
	}
}
