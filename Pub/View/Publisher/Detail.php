<?php

declare(strict_types=1);

namespace cv6\RPG\Pub\View\Publisher;

use XF\Mvc\View;

class Detail extends View
{
	public function renderHtml()
	{
		$templater = $this->renderer->getTemplater();
		$sections = is_array($this->params['sections'] ?? null) ? $this->params['sections'] : [];

		foreach ($sections as &$section)
		{
			$template = (string)($section['template'] ?? '');
			$params = is_array($section['params'] ?? null) ? $section['params'] : [];
			$section['html'] = $template !== ''
				? $templater->renderTemplate($template, $params)
				: '';
		}
		unset($section);

		$this->params['sections'] = $sections;

		return null;
	}
}
