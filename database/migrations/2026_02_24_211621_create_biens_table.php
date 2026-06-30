<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBiensTable extends Migration
{
    public function up()
    {
        Schema::create('biens', function (Blueprint $table) {
            $table->id();
            $table->text('description');
            $table->string('type_bien'); // terrain, maison, immeuble, location

            // Champs spécifiques aux maisons/appartements
            $table->string('meuble')->nullable();
            $table->integer('nombre_de_pieces')->nullable();
            $table->integer('superficie_habitable')->nullable();
            $table->integer('nombre_salles_bain')->nullable();

            // Champs spécifiques aux immeubles
            $table->integer('nombre_appartements')->nullable();

            // Champs spécifiques aux terrains
            $table->integer('superficie')->nullable();
            $table->string('titre_foncier')->nullable();

            // Champs spécifiques aux locations
            $table->decimal('loyer', 10, 2)->nullable();
            $table->string('avance', 10, 2)->nullable();
            $table->decimal('caution', 15, 2)->null();

            // Champs communs
            $table->string('adresse')->nullable();
            $table->string('departement')->nullable();
            $table->string('commune')->nullable();
            $table->string('arrondissement')->nullable();
            $table->string('acte_propriete')->nullable();
            $table->string('certificat_non_gage')->nullable();
            $table->string('plan_topographique')->nullable();
            $table->string('quitus_fiscal')->nullable();
            $table->string('photo_un')->nullable();
            $table->string('photo_deux')->nullable();
            $table->string('photo_trois')->nullable();
            $table->string('photo_quatre')->nullable();
            $table->string('video')->nullable();
            $table->string('type_operation')->nullable();
            $table->string('statut')->default('En attente de validation');
           
            // Relation avec utilisateur
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->decimal('prix', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('biens');
    }
}