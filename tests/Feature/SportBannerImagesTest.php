<?php

namespace Tests\Feature;

use Tests\TestCase;

class SportBannerImagesTest extends TestCase
{
    public function test_every_sport_facility_has_an_existing_banner()
    {
        foreach (config('sports_facilities') as $facility) {
            $this->assertArrayHasKey('image', $facility);
            $this->assertFileExists(public_path($facility['image']));
        }
    }

    public function test_facility_page_references_all_sport_banners()
    {
        $response = $this->get('/facilities')->assertOk();

        foreach (config('sports_facilities') as $facility) {
            $response->assertSee(asset($facility['image']), false);
        }
    }
}
