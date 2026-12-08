<?php

namespace Tests;

use App\Enums\PublishStatus;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use App\Support\Settings;
use Database\Seeders\AccessControlSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Storage;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    /** Perfis e permissões são necessários em todos os testes. */
    protected bool $seed = true;

    protected string $seeder = AccessControlSeeder::class;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('uploads');
        $this->withoutVite();
        app(Settings::class)->flush();
    }

    protected function admin(): User
    {
        return User::factory()->admin()->create();
    }

    protected function superAdmin(): User
    {
        return User::factory()->superAdmin()->create();
    }

    protected function editor(): User
    {
        return User::factory()->create();
    }

    protected function makeService(array $attributes = []): Service
    {
        return Service::create(array_merge([
            'title' => 'Fornecimento de material de escritório',
            'excerpt' => 'Material de escritório e de expediente.',
            'status' => PublishStatus::Published,
        ], $attributes));
    }

    protected function makeProject(array $attributes = []): Project
    {
        return Project::create(array_merge([
            'title' => 'Projecto de teste',
            'excerpt' => 'Resumo do projecto.',
            'location' => 'Luanda',
            'status' => PublishStatus::Published,
        ], $attributes));
    }
}
