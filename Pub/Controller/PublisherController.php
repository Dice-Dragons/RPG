<?php

declare(strict_types=1);

namespace cv6\RPG\Pub\Controller;

use cv6\Core\Option\Check as CoreOptionCheck;
use cv6\RPG\Data\Country;
use cv6\RPG\Entity\Publisher;
use cv6\RPG\Option\Publisher as PublisherOption;
use cv6\RPG\Repository\PublisherRepository;
use XF\ControllerPlugin\ReportPlugin;
use XF\Mvc\ParameterBag;
use XF\Mvc\Reply\AbstractReply;
use XF\Pub\Controller\AbstractController;

class PublisherController extends AbstractController
{
	protected function preDispatchController($action, ParameterBag $params)
	{
		$this->assertPublisherSystemActive();
	}

	public function actionIndex(ParameterBag $params): AbstractReply
	{
		$publisherIdOrSlug = $params['url_slug'] ?: $params['publisher_id'];
		if ($publisherIdOrSlug)
		{
			$publisher = $this->assertViewablePublisher($publisherIdOrSlug);
			return $this->displayPublisher($publisher);
		}

		$sort = $this->filter('sort', 'str', 'origin');
		switch (strtolower($sort))
		{
			case 'origin':
				$publisherData = $this->getPublisherRepo()->getPublisherDataAlphabetical(false);
				break;
			case 'abc':
			default:
				$publisherData = $this->getPublisherRepo()->getPublisherDataAlphabetical(true);
				break;
		}

		/** @var Country $countryData */
		$countryData = $this->app->data('cv6\RPG:Country');
		$countryFilter = $countryData->normalizeCode($this->filter('country', 'str'));
		if (!$countryData->isValidCountryCode($countryFilter))
		{
			$countryFilter = '';
		}

		$viewMatrix = CoreOptionCheck::normalizeViewMatrix(
			\XF::options()->cv6RpgPublisherViews ?? [],
			PublisherOption::PUBLISHER_VIEW_KEYS,
			'grid'
		);
		$activeViews = $viewMatrix['enabled'];
		$activeViewKeys = array_keys($activeViews);
		$defaultView = $viewMatrix['default'];

		$requestedView = strtolower($this->filter('view', 'str'));
		if ($requestedView === '' || !in_array($requestedView, $activeViewKeys, true))
		{
			$viewMode = $defaultView;
		}
		else
		{
			$viewMode = $requestedView;
		}

		$countryCounts = [];
		$allFlat = [];

		foreach ($publisherData['publisher'] as $list)
		{
			foreach ($list as $pub)
			{
				$code = $countryData->normalizeCode((string)$pub->country_code);
				if ($code !== '' && $countryData->isValidCountryCode($code))
				{
					$countryCounts[$code] = ($countryCounts[$code] ?? 0) + 1;
				}
				$allFlat[] = $pub;
			}
		}

		$rawProviders = [];
		$this->app->fire('cv6_rpg_publisher_list_providers', [&$rawProviders, $allFlat, $this]);

		$providerFilters = [];
		$providerBadgesByPublisher = [];
		$activeProviderFilterKeys = [];
		$activeProviderLabels = [];
		$activeProviderCounts = [];

		foreach ($rawProviders as $providerKey => $provider)
		{
			if (!is_array($provider))
			{
				continue;
			}

			$filterKey = preg_replace('/[^a-zA-Z0-9_]/', '', (string)($provider['filter_key'] ?? ''));
			$counts = is_array($provider['counts'] ?? null) ? $provider['counts'] : [];
			$normalizedCounts = [];
			$computedTotalWithItems = 0;

			foreach ($allFlat as $pub)
			{
				$pid = (int)$pub->publisher_id;
				$count = max(0, (int)($counts[$pid] ?? 0));
				if ($count > 0)
				{
					$normalizedCounts[$pid] = $count;
					$computedTotalWithItems++;
				}
			}

			$totalWithItems = array_key_exists('total_with_items', $provider)
				? max(0, (int)$provider['total_with_items'])
				: $computedTotalWithItems;

			$badgeSingular = (string)($provider['badge_singular'] ?? '');
			$badgePlural = (string)($provider['badge_plural'] ?? $badgeSingular);

			foreach ($normalizedCounts as $pid => $count)
			{
				$unitLabel = ($count === 1) ? $badgeSingular : $badgePlural;
				$displayLabel = trim($count . ' ' . $unitLabel);
				$providerBadgesByPublisher[$pid][] = [
					'key' => (string)$providerKey,
					'count' => $count,
					'label' => $displayLabel,
					'title' => $displayLabel,
				];
			}

			$filterLabel = (string)($provider['filter_label'] ?? '');
			if ($filterKey !== '' && $totalWithItems > 0 && $filterLabel !== '')
			{
				$isFilterActive = $this->filter($filterKey, 'bool');
				$providerFilters[] = [
					'key' => (string)$providerKey,
					'filter_key' => $filterKey,
					'filter_label' => $filterLabel,
					'total_with_items' => $totalWithItems,
					'is_active' => $isFilterActive,
				];

				if ($isFilterActive)
				{
					$activeProviderFilterKeys[$filterKey] = 1;
					$activeProviderLabels[] = $filterLabel;
					$activeProviderCounts[] = $normalizedCounts;
				}
			}
		}

		$countryOptions = [];
		foreach ($countryCounts as $code => $count)
		{
			$countryOptions[$code] = [
				'code' => $code,
				'name' => $countryData->getCountryName($code),
				'count' => $count,
			];
		}
		uasort($countryOptions, static function (array $a, array $b): int {
			return strcasecmp($a['name'], $b['name']);
		});

		$grouped = [];
		$flatFiltered = [];
		$totalFiltered = 0;

		foreach ($publisherData['publisher'] as $char => $list)
		{
			$matching = [];
			foreach ($list as $pub)
			{
				$pid = (int)$pub->publisher_id;
				if ($countryFilter !== '' && $countryData->normalizeCode((string)$pub->country_code) !== $countryFilter)
				{
					continue;
				}

				$matchesProviders = true;
				foreach ($activeProviderCounts as $requiredCounts)
				{
					if (($requiredCounts[$pid] ?? 0) < 1)
					{
						$matchesProviders = false;
						break;
					}
				}
				if (!$matchesProviders)
				{
					continue;
				}

				$matching[] = $pub;
				$flatFiltered[] = $pub;
				$totalFiltered++;
			}

			if (!empty($matching))
			{
				$grouped[$char] = $matching;
			}
		}

		$activeFilters = [];
		$clearFilterParams = [];
		if ($countryFilter !== '')
		{
			$activeFilters['country'] = $countryFilter;
			$clearFilterParams['country'] = null;
		}
		foreach ($activeProviderFilterKeys as $fk => $fv)
		{
			$activeFilters[$fk] = $fv;
		}
		foreach ($providerFilters as $pf)
		{
			$clearFilterParams[$pf['filter_key']] = null;
		}
		if ($viewMode !== $defaultView)
		{
			$activeFilters['view'] = $viewMode;
		}

		$countryFilterName = $countryFilter !== '' ? ($countryOptions[$countryFilter]['name'] ?? '') : '';
		$activeFilterLabelParts = [];
		if ($countryFilterName !== '')
		{
			$activeFilterLabelParts[] = $countryFilterName;
		}
		foreach ($activeProviderLabels as $lbl)
		{
			$activeFilterLabelParts[] = $lbl;
		}

		$viewParams = [
			'publisherData' => [
				'totalpublisher' => $totalFiltered,
				'alltotal' => (int)$publisherData['totalpublisher'],
				'publisher' => $grouped,
				'flat' => $flatFiltered,
			],
			'sort' => $sort,
			'viewMode' => $viewMode,
			'defaultView' => $defaultView,
			'activeViews' => $activeViews,
			'activeViewCount' => count($activeViews),
			'providerFilters' => $providerFilters,
			'providerBadgesByPublisher' => $providerBadgesByPublisher,
			'countryFilter' => $countryFilter,
			'countryFilterName' => $countryFilterName,
			'countryOptions' => $countryOptions,
			'activeFilters' => $activeFilters,
			'clearFilterParams' => $clearFilterParams,
			'hasActiveFilters' => ($countryFilter !== '' || !empty($activeProviderFilterKeys)),
			'activeFilterButtonLabel' => implode(' · ', $activeFilterLabelParts),
		];

		return $this->view('cv6\RPG:Publisher\Listing', 'cv6_rpg_publisher_list', $viewParams);
	}

	public function actionReport(ParameterBag $params): AbstractReply
	{
		$publisherIdOrSlug = $params['url_slug'] ?: $params['publisher_id'];
		$publisher = $this->assertViewablePublisher($publisherIdOrSlug);

		if (!$publisher->canReport($error))
		{
			return $this->noPermission($error);
		}

		/** @var ReportPlugin $reportPlugin */
		$reportPlugin = $this->plugin(ReportPlugin::class);
		return $reportPlugin->actionReport(
			'cv6_publisher',
			$publisher,
			$this->buildLink('rpg/publisher/report', $publisher),
			$this->buildLink('rpg/publisher', $publisher)
		);
	}

	public function displayPublisher(Publisher $publisher): AbstractReply
	{
		$this->assertCanonicalUrl($this->buildLink('rpg/publisher', $publisher));

		$rawSections = [];
		$this->app->fire('cv6_rpg_publisher_detail_sections', [&$rawSections, $publisher, $this]);

		$sections = [];
		$index = 0;
		foreach ($rawSections as $key => $section)
		{
			if (!is_array($section))
			{
				continue;
			}
			$template = trim((string)($section['template'] ?? ''));
			if ($template === '')
			{
				continue;
			}
			$sections[] = [
				'key' => (string)$key,
				'order' => (int)($section['order'] ?? 100),
				'index' => $index++,
				'template' => $template,
				'params' => is_array($section['params'] ?? null) ? $section['params'] : [],
				'badge_label' => trim((string)($section['badge_label'] ?? '')),
			];
		}

		usort($sections, static function (array $a, array $b): int {
			if ($a['order'] === $b['order'])
			{
				return $a['index'] <=> $b['index'];
			}
			return $a['order'] <=> $b['order'];
		});

		$heroBadges = [];
		foreach ($sections as $section)
		{
			if ($section['badge_label'] !== '')
			{
				$heroBadges[] = $section['badge_label'];
			}
		}

		$viewParams = [
			'publisher' => $publisher,
			'sections' => $sections,
			'heroBadges' => $heroBadges,
		];

		return $this->view('cv6\RPG:Publisher\Detail', 'cv6_rpg_publisher_detail', $viewParams);
	}

	protected function assertViewablePublisher($publisherIdOrSlug): Publisher
	{
		if ($publisherIdOrSlug === null || $publisherIdOrSlug === '')
		{
			throw $this->exception($this->notFound(\XF::phrase('cv6_rpg_requested_publisher_not_found')));
		}

		$finder = $this->em()->getFinder('cv6\RPG:Publisher');
		if (is_int($publisherIdOrSlug) || $publisherIdOrSlug === strval(intval($publisherIdOrSlug)))
		{
			$finder->where('publisher_id', (int)$publisherIdOrSlug);
		}
		else
		{
			$finder->where('url_slug', (string)$publisherIdOrSlug);
		}

		/** @var Publisher|null $publisher */
		$publisher = $finder->fetchOne();
		if ($publisher === null || !$publisher->canView())
		{
			throw $this->exception($this->notFound(\XF::phrase('cv6_rpg_requested_publisher_not_found')));
		}

		return $publisher;
	}

	protected function assertPublisherSystemActive(): void
	{
		if (!\XF::options()->cv6RpgEnablePublisher)
		{
			throw $this->exception(
				$this->noPermission(\XF::phrase('cv6_rpg_publisher_inactive'))
			);
		}

		if (!\XF::visitor()->hasPermission('cv6Rpg', 'viewPublisher'))
		{
			throw $this->exception(
				$this->noPermission()
			);
		}
	}

	protected function getPublisherRepo(): PublisherRepository
	{
		/** @var PublisherRepository $repo */
		$repo = $this->repository('cv6\RPG:Publisher');
		return $repo;
	}
}
