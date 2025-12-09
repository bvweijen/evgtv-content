<?php

namespace App\Actions;

use App\API\Xibo;
use DomainException;
use Illuminate\Support\Collection;

class UpdateSportLinkLayouts
{
    public function __construct(
        private Xibo $xibo,
        private SportLinkMatches $sportLink,
    ) {
        //
    }

    public function __invoke(): void
    {
        $sportLinkLayouts = $this->xibo->get('layout', [
            'folderId' => config('services.sportlink.api_layout_folder'),
            'embed' => 'regions,playlists,widgets',
            'showDrafts' => true,
            'length' => 500,
        ]);

        if (empty($sportLinkLayouts)) {
            throw new DomainException('No sport-link layouts found');
        }

        $collection = Collection::make($sportLinkLayouts);

        $collection
            //->where('layout', '[OnB3jp7ihm] - TOGB')
            ->where('publishedStatus', 'Published')
            ->whereNull('parentId')
            ->each(function ($parentLayout) use ($collection) {
                // Get the draft layout
                $draftLayout = $collection->where('parentId', $parentLayout['layoutId'])->first();

                if ($draftLayout === null) {
                    $draftLayout = $this->xibo->clientWithToken()->put('layout/checkout/' . $parentLayout['layoutId'])->json();
                }

                if (isset($draftLayout['isLocked']['layoutId'])) {
                    throw new DomainException("Layout [{$draftLayout['layoutId']}] locked");
                }

                // Create a new region
                $region = $this->createRegion($draftLayout['layoutId']);

                // Get the client ID from the layout title
                $clientID = $this->getClientId($draftLayout['layout']);

                // Get the count of all matches for client
                $matches = $this->sportLink->__invoke($clientID);

                // Calculate the total amount of pages (minimum is 1)
                $pages = max((int) ceil($matches->count() / 20), 1);

                for ($page = 1; $page <= $pages; $page++) {
                    // Add webpage widget to the region
                    $widget = $this->xibo->post(vsprintf('playlist/widget/%s/%s', [
                        'webpage',
                        $region['regionPlaylist']['playlistId'],
                    ]));

                    $duration = match ($pages) {
                        1 => 30,
                        2,3 => 20,
                        default => 15,
                    };

                    // Update the webpage widget
                    $this->xibo->clientWithToken()->put("playlist/widget/{$widget['widgetId']}?webpage", [
                        'name' => sprintf('[%s] - %d', $clientID, $page),
                        'uri' => sprintf('https://content.evgtv.nl/sport-link/%s/%s', $clientID, $page),
                        'useDuration' => true,
                        'duration' => $duration,
                        'modeId' => 3,
                        'pageWidth' => 1920,
                        'pageHeight' => 1080,
                    ])->json();
                }

                // Delete all other regions
                foreach ($draftLayout['regions'] as $region) {
                    $this->xibo->clientWithToken()->delete('region/' . $region['regionId']);
                }

                // Publish layout
                $this->xibo
                    ->clientWithToken()
                    ->put('layout/publish/' . $parentLayout['layoutId'], ['publishNow' => 1])
                    ->json();
            });
    }

    /**
     * Create a region for the layout
     *
     * @param string $layoutId
     * @return array
     */
    private function createRegion(string $layoutId): array
    {
        $region = $this->xibo->post("region/{$layoutId}", [
            'name' => 'Region created by API',
            'width' => 1920,
            'height' => 1080,
            'top' => 0,
            'left' => 0,
        ]);

        if (isset($region['message']) && !empty($region['error'])) {
            throw new DomainException('Region playlist error: ' . $region['message']);
        }

        if (!isset($region['regionPlaylist']['playlistId'])) {
            throw new DomainException('Region playlist not found for ' . $layoutId);
        }

        return $region;
    }

    /**
     * Get the client ID from the layout title
     *
     * @param string $title
     * @return string
     */
    private function getClientId(string $title): string
    {
        $pattern = '/\[(.*?)]/';

        if (!preg_match($pattern, $title, $matches)) {
            throw new DomainException('No Client ID found for ' . $title);
        }

        return $matches[1];
    }
}
