<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2026
 */

use App\Addons\Sentry\SentryServiceProvider;
use App\Extensions\ExtensionManager;
use App\Models\Admin\Permission;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class SentrySettingsTest extends TestCase
{
    use RefreshDatabase;

    // A domain that never resolves: nothing can be sent to it.
    private const SAVED = 'https://saved-key@sentry.invalid/1';

    private const TYPED = 'https://typed-key@sentry.invalid/2';

    private string $folder;

    public function createApplication(): Application
    {
        $app = parent::createApplication();
        ExtensionManager::writeExtensionJson([
            'addons' => [[
                'uuid' => 'sentry',
                'version' => '1.1',
                'type' => 'addon',
                'installed' => true,
                'enabled' => true,
                'api' => ['providers' => [['provider' => SentryServiceProvider::class]]],
            ]],
        ]);
        $app['extension']->autoload($app);
        $app['router']->getRoutes()->refreshNameLookups();

        return $app;
    }

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake();
        Http::preventStrayRequests();
        // The settings are written in a file of the test, never in the one of the application.
        $this->folder = sys_get_temp_dir().'/sentry-settings-'.bin2hex(random_bytes(8));
        File::makeDirectory($this->folder);
        File::put($this->folder.'/settings.txt', 'SENTRY_LARAVEL_DSN='.self::SAVED."\n");
        $_ENV['APP_CONFIG_CACHE'] = $this->folder.'/config.php';
        $this->app->useEnvironmentPath($this->folder)->loadEnvironmentFrom('settings.txt');
        $this->assertSame([$this->folder.'/settings.txt', $this->folder.'/config.php'], [$this->app->environmentFilePath(), $this->app->getCachedConfigPath()]);

        config(['sentry.dsn' => self::SAVED]);
        $this->actingAs($this->createAdminWithPermissions([Permission::MANAGE_EXTENSIONS]), 'admin');
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->folder);
        unset($_ENV['APP_CONFIG_CACHE']);
        parent::tearDown();
    }

    public function test_the_page_says_that_a_dsn_is_saved_without_writing_it(): void
    {
        $page = $this->get($this->page())->assertOk()->assertSee(__('admin.secret.saved'))->assertDontSee('saved-key')->getContent();
        $this->assertStringContainsString(' value=""', $this->dsnField($page));

        config(['sentry.dsn' => null]);
        $this->get($this->page())->assertOk()->assertDontSee(__('admin.secret.saved'));
    }

    public function test_an_empty_dsn_keeps_the_saved_one_and_a_new_one_replaces_it(): void
    {
        $this->save(['dsn' => '', 'environment' => 'staging'])->assertSessionHasNoErrors();
        $this->assertSame([self::SAVED, 'staging'], [$this->written('SENTRY_LARAVEL_DSN'), $this->written('SENTRY_ENVIRONMENT')]);

        $this->save(['dsn' => self::TYPED])->assertSessionHasNoErrors();
        $this->assertSame(self::TYPED, $this->written('SENTRY_LARAVEL_DSN'));
    }

    public function test_a_dsn_is_required_when_none_is_saved(): void
    {
        config(['sentry.dsn' => null]);

        $this->save(['dsn' => ''])->assertSessionHasErrors('dsn');
        $this->assertNull($this->written('SENTRY_ENVIRONMENT'));
    }

    public function test_a_refused_form_asks_for_the_dsn_again(): void
    {
        $this->save(['dsn' => self::TYPED, 'environment' => 'typed-environment', 'traces_sample_rate' => 'none'])->assertSessionHasErrors('traces_sample_rate');

        $this->assertStringNotContainsString('-key', json_encode(session()->all()));
        $page = $this->get($this->page())->assertOk()->assertSee('typed-environment')->assertDontSee('typed-key')->getContent();
        $this->assertStringContainsString(' value=""', $this->dsnField($page));
        $this->assertSame(self::SAVED, $this->written('SENTRY_LARAVEL_DSN'));
    }

    private function page(): string
    {
        return route('admin.settings.show', ['card' => 'extensions', 'uuid' => 'sentry']);
    }

    private function save(array $changes): TestResponse
    {
        return $this->from($this->page())->put(route('admin.sentry.settings'), $changes + ['environment' => 'production', 'traces_sample_rate' => 1, 'profiles_sample_rate' => 1]);
    }

    private function written(string $key): ?string
    {
        return preg_match('/^'.$key.'=(.*)$/m', File::get($this->folder.'/settings.txt'), $match) ? $match[1] : null;
    }

    private function dsnField(string $page): string
    {
        $this->assertSame(1, preg_match('/<input[^>]*name="dsn"[^>]*>/', $page, $match));

        return $match[0];
    }
}
