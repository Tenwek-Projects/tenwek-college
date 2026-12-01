<?php

namespace Tests\Feature;

use App\Support\Seo\SeoPresenter;
use Illuminate\Http\Request;
use Tests\TestCase;

class SeoPresenterTest extends TestCase
{
    public function test_staging_keeps_production_canonical_and_is_not_indexable(): void
    {
        $request = Request::create('https://college.tenwekhosp.org/cohs/diploma-in-nursing');
        $seo = SeoPresenter::build($request);
        $this->assertSame('https://tenwekhospitalcollege.ac.ke/cohs/diploma-in-nursing', $seo['canonical']);
        $this->assertSame('noindex,follow', $seo['robots']);
        $this->assertStringContainsString('KRCHN', $seo['title']);
        $this->assertStringContainsString('Bomet', $seo['description']);
        $this->assertSame('https://tenwekhospitalcollege.ac.ke#organization', $seo['json_ld'][0]['@id']);
    }

    public function test_production_is_indexable_and_editor_overrides_are_preserved(): void
    {
        $seo = SeoPresenter::build(Request::create('https://tenwekhospitalcollege.ac.ke/cohs'), ['title' => 'College-approved title']);
        $this->assertSame('College-approved title', $seo['title']);
        $this->assertStringStartsWith('index,follow', $seo['robots']);
        $this->assertSame('https://tenwekhospitalcollege.ac.ke/cohs', $seo['canonical']);
    }

    public function test_staging_responses_expose_noindex_header_and_no_staging_sitemap_advertisement(): void
    {
        $this->get('https://college.tenwekhosp.org/robots.txt')
            ->assertOk()->assertHeader('X-Robots-Tag', 'noindex, follow')
            ->assertDontSee('Sitemap:');
    }
}
