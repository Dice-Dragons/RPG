<?php

declare(strict_types=1);

namespace cv6\RPG\Report;

use XF\Entity\Report;
use XF\Mvc\Entity\Entity;
use XF\Report\AbstractHandler;

class Publisher extends AbstractHandler
{
	protected function canViewContent(Report $report)
	{
		return \XF::visitor()->hasPermission('cv6Rpg', 'viewPublisher');
	}

	public function setupReportEntityContent(Report $report, Entity $content)
	{
		/** @var \cv6\RPG\Entity\Publisher $content */
		$report->content_user_id = 0;
		$report->content_info = [
			'message' => $content->title,
			'publisher' => [
				'publisher_id' => $content->publisher_id,
				'url_slug' => $content->url_slug,
				'title' => $content->title,
			],
		];
	}

	public function getContentTitle(Report $report)
	{
		return \XF::phrase('cv6_rpg_publisher_x', [
			'title' => \XF::app()->stringFormatter()->censorText($report->content_info['publisher']['title']),
		]);
	}

	public function getContentMessage(Report $report)
	{
		return $report->content_info['message'];
	}

	public function getContentLink(Report $report)
	{
		$linkData = $report->content_info['publisher'];
		return \XF::app()->router('public')->buildLink('rpg/publisher', $linkData);
	}

	public function getEntityWith()
	{
		return;
	}
}
