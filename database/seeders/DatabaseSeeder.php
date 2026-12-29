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
        // 1. catégories (Bureautique reste vide pour tester la suppression)
        $categories = [];
        foreach (['Informatique', 'Téléphonie', 'Électroménager', 'Bureautique'] as $nom) {
            $categories[$nom] = Categorie::create(['nom' => $nom]);
        }

        // 2. fournisseurs
        $condor = Fournisseur::create(['nom' => 'Condor Distribution', 'ville' => 'Bordj Bou Arreridj']);
        $tech = Fournisseur::create(['nom' => 'Tech Sétif', 'ville' => 'Sétif']);
        $alger = Fournisseur::create(['nom' => 'Alger Import', 'ville' => 'Alger']);

        // 3. produits : nom, référence, prix, stock, catégorie, fournisseur, prix d'achat, garantie (mois)
        $produits = [
            ['PC portable HP', 'PC-HP-001', 95000, 10, 'Informatique', $tech, 82000, 24],
            ['Souris Logitech', 'SR-LOG-001', 1500, 50, 'Informatique', $tech, 900, null],
            ['Clavier mécanique', 'CL-RD-001', 6500, 15, 'Informatique', $alger, 4800, 12],
            ['Écran Samsung 24 pouces', 'EC-SAM-024', 28000, 4, 'Informatique', $condor, 23000, 24],
            ['Imprimante Canon', 'IM-CAN-001', 22000, 7, 'Informatique', $alger, 18500, 12],
            ['Disque SSD 512 Go', 'SSD-KG-512', 8900, 30, 'Informatique', $tech, 6700, 36],
            ['Samsung Galaxy A15', 'TL-SAM-015', 32000, 20, 'Téléphonie', $condor, 27000, 12],
            ['Xiaomi Redmi 13', 'TL-XIA-013', 29000, 18, 'Téléphonie', $alger, 24500, 12],
            ['Écouteurs Bluetooth', 'EC-BT-001', 3500, 3, 'Téléphonie', $alger, 2100, null],
            ['Chargeur rapide 33W', 'CH-33W-001', 1800, 60, 'Téléphonie', $condor, 1100, 6],
            ['Réfrigérateur Condor', 'RF-CDR-001', 78000, 5, 'Électroménager', $condor, 65000, 24],
            ['Micro-ondes', 'MO-IRS-001', 17500, 9, 'Électroménager', $condor, 14000, 12],
        ];

        foreach ($produits as [$nom, $reference, $prix, $stock, $categorie, $fournisseur, $achat, $mois]) {
            $produit = Produit::create([
                'nom' => $nom,
                'reference' => $reference,
                'prix' => $prix,
                'stock' => $stock,
                'categorie_id' => $categories[$categorie]->id,
            ]);

            $produit->fournisseurs()->attach($fournisseur->id, ['prix_achat' => $achat]);

            if ($mois) {
                $produit->garantie()->create([
                    'duree_mois' => $mois,
                    'conditions' => 'Pannes de fabrication. Hors casse et dégâts causés par l\'eau.',
                ]);
            }
        }
    }
}
