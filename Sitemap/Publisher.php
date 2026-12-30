<?php

declare(strict_types=1);

namespace cv6\RPG\Sitemap;

use XF\Sitemap\AbstractHandler;
use XF\Sitemap\Entry;

class Publisher extends AbstractHandler
{
	public function getRecords($start)
	{
		$ids = $this->getIds('xf_cv6_publisher', 'publisher_id', $start);

		$finder = $this->app->finder('cv6\RPG:Publisher');
		return $finder
			->where('publisher_id', $ids)
			->where('active', 1)
			->order('publisher_id')
			->fetch();
	}

	public function getEntry($record)
	{
		$url = $this->app->router('public')->buildLink('rpg/publisher', $record);
		return Entry::create($url);
	}

	public function basePermissionCheck()
	{
		return (bool)\XF::options()->cv6RpgEnablePublisher;
	}
}
