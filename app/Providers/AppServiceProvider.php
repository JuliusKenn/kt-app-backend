<?php

namespace App\Providers;

use App\Repositories\Interfaces\FamilyTreeRepositoryInterface;
use App\Repositories\Interfaces\PersonRepositoryInterface;
use App\Repositories\Interfaces\RelationshipRepositoryInterface;
use App\Repositories\Eloquent\EloquentFamilyTreeRepository;
use App\Repositories\Eloquent\EloquentPersonRepository;
use App\Repositories\Eloquent\EloquentRelationshipRepository;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind repository interfaces to implementations
        $this->app->bind(
            FamilyTreeRepositoryInterface::class,
            EloquentFamilyTreeRepository::class
        );

        $this->app->bind(
            PersonRepositoryInterface::class,
            EloquentPersonRepository::class
        );

        $this->app->bind(
            RelationshipRepositoryInterface::class,
            EloquentRelationshipRepository::class
        );
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        
        // Fix for prefix array issue - ensure prefix is always string
        \Illuminate\Database\Schema\Builder::macro('hasTable', function ($table) {
            $prefix = $this->connection->getTablePrefix();
            if (is_array($prefix)) {
                $prefix = '';
            }
            $table = (string) $prefix . $table;
            
            foreach ($this->getTables(false) as $value) {
                if (strtolower($table) === strtolower($value['name'])) {
                    return true;
                }
            }
            return false;
        });
    }
}

