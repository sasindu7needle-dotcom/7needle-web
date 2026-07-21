<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PersistentMediaTest extends TestCase
{
    private string $contentRoot;

    protected function setUp(): void
    {
        parent::setUp();

        $this->contentRoot = storage_path('framework/testing/persistent-media-'.uniqid());
        config(['site.content_root' => $this->contentRoot]);
        Storage::fake('media');
    }

    protected function tearDown(): void
    {
        if (isset($this->contentRoot) && File::isDirectory($this->contentRoot)) {
            File::deleteDirectory($this->contentRoot);
        }

        parent::tearDown();
    }

    public function test_persistent_media_is_served_without_a_public_symlink(): void
    {
        Storage::disk('media')->put('homepage/logo.png', 'image-content');

        $this->get('/uploads/homepage/logo.png')
            ->assertOk()
            ->assertHeader('Cache-Control', 'public, max-age=31536000, immutable')
            ->assertContent('image-content');
    }

    public function test_homepage_upload_is_written_to_the_media_disk(): void
    {
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='
        );

        $response = $this->withSession(['admin_logged_in' => true])->postJson(
            '/api/admin/homepage/settings',
            [
                'hero_title' => 'Hero',
                'hero_desc' => 'Description',
                'hero_btn_text' => 'Learn more',
                'hero_btn_link' => '/about',
                'about_title' => 'About',
                'about_desc' => 'About description',
                'about_badge_number' => '7+',
                'about_badge_label' => 'Years',
                'client_logos_title' => 'Clients',
                'new_client_logos' => [
                    UploadedFile::fake()->createWithContent('client.png', $png),
                ],
            ]
        );

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertCount(1, Storage::disk('media')->allFiles('homepage'));

        $settings = json_decode(File::get($this->contentRoot.'/homepage_settings.json'), true);
        $this->assertStringStartsWith('/uploads/homepage/', $settings['client_logos'][0]);
    }
}
