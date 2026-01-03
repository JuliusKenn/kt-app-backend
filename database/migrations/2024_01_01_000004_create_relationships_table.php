<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('relationships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('people')->onDelete('cascade');
            $table->foreignId('related_person_id')->constrained('people')->onDelete('cascade');
            $table->enum('relationship_type', ['parent', 'child', 'spouse']);
            $table->timestamps();

            $table->index('person_id');
            $table->index('related_person_id');
            
            // Prevent duplicate relationships
            $table->unique(['person_id', 'related_person_id', 'relationship_type'], 'unique_relationship');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('relationships');
    }
};

