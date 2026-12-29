<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Fournisseur;
use App\Models\Produit;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Categories
        $informatique = Categorie::create(['nom' => 'Informatique']);
        $telephonie = Categorie::create(['nom' => 'Téléphonie']);
        Categorie::create(['nom' => 'Bureautique']); // فارغة: نجربو بيها المسح

        // 2. Produits
        $pc = Produit::create([
            'nom' => 'PC HP', 'reference' => 'PC-HP-001',
            'prix' => 95000, 'stock' => 10,
            'categorie_id' => $informatique->id,
        ]);

        $souris = Produit::create([
            'nom' => 'Souris Logitech', 'reference' => 'SR-LOG-001',
            'prix' => 1500, 'stock' => 50,
            'categorie_id' => $informatique->id,
        ]);

        $phone = Produit::create([
            'nom' => 'Samsung A15', 'reference' => 'TL-SAM-001',
            'prix' => 32000, 'stock' => 20,
            'categorie_id' => $telephonie->id,
        ]);

        // 3. Garanties (بالـ relation، produit_id يتعمر وحدو)
        $pc->garantie()->create(['duree_mois' => 24, 'conditions' => 'Pannes matérielles']);
        $phone->garantie()->create(['duree_mois' => 12, 'conditions' => 'Hors casse et eau']);

        // 4. Fournisseurs
        $condor = Fournisseur::create(['nom' => 'Condor Distribution', 'ville' => 'Bordj Bou Arreridj']);
        $tech = Fournisseur::create(['nom' => 'Tech Sétif', 'ville' => 'Sétif']);

        // 5. Associations (attach تزيد سطر في الـ pivot)
        $pc->fournisseurs()->attach($condor->id, ['prix_achat' => 80000]);
        $pc->fournisseurs()->attach($tech->id, ['prix_achat' => 82000]);
        $souris->fournisseurs()->attach($tech->id, ['prix_achat' => 900]);
        $phone->fournisseurs()->attach($condor->id, ['prix_achat' => 27000]);
    }
}