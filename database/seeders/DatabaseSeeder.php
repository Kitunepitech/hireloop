<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Ad;
use App\Models\Category;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Application;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Catégories de test
        $tech = Category::firstOrCreate(['name' => 'Informatique / Tech']);
        $marketing = Category::firstOrCreate(['name' => 'Marketing & Com']);
        $design = Category::firstOrCreate(['name' => 'Design / UX']);
        $finance = Category::firstOrCreate(['name' => 'Finance / Gestion']);

        // 1. Administrateur unique
        User::create([
            'first_name' => 'Admin',
            'last_name'  => 'Principal',
            'email'      => 'admin@epitech.fr',
            'password'   => Hash::make('admin123admin'),
            'role'       => UserRole::ADMIN,
        ]);

        // 2. 5 Entreprises de test
        $company1 = Company::firstOrCreate(['name' => 'Orange']);
        $company2 = Company::firstOrCreate(['name' => 'TechVision']);
        $company3 = Company::firstOrCreate(['name' => 'InnovateLab']);
        $company4 = Company::firstOrCreate(['name' => 'WebStudio Paris']);
        $company5 = Company::firstOrCreate(['name' => 'DataPulse']);

        $companies = [$company1, $company2, $company3, $company4, $company5];

        // 3. 5 Recruteurs avec des noms/prénoms personnalisés (un par entreprise)
        $recruitersData = [
            ['first_name' => 'Marc', 'last_name' => 'Leroy', 'email' => 'marc.leroy@hireloop.fr'],
            ['first_name' => 'Sophie', 'last_name' => 'Martin', 'email' => 'sophie.martin@techvision.fr'],
            ['first_name' => 'Thomas', 'last_name' => 'Bernard', 'email' => 'thomas.bernard@innovatelab.fr'],
            ['first_name' => 'Julie', 'last_name' => 'Petit', 'email' => 'julie.petit@webstudio.fr'],
            ['first_name' => 'Alexandre', 'last_name' => 'Moreau', 'email' => 'alexandre.moreau@datapulse.fr'],
        ];

        foreach ($recruitersData as $index => $recruiter) {
            User::create([
                'first_name' => $recruiter['first_name'],
                'last_name'  => $recruiter['last_name'],
                'email'      => $recruiter['email'],
                'password'   => Hash::make('password123'),
                'role'       => UserRole::RECRUITER,
                'company_id' => $companies[$index]->id,
            ]);
        }

        // 4. 15 Candidats avec des noms/prénoms personnalisés
        $candidatesData = [
            ['first_name' => 'Lucas', 'last_name' => 'Durand'],
            ['first_name' => 'Emma', 'last_name' => 'Roux'],
            ['first_name' => 'Nathan', 'last_name' => 'Fournier'],
            ['first_name' => 'Chloé', 'last_name' => 'Girard'],
            ['first_name' => 'Antoine', 'last_name' => 'Bonnet'],
            ['first_name' => 'Camille', 'last_name' => 'Laurent'],
            ['first_name' => 'Maxime', 'last_name' => 'Lefebvre'],
            ['first_name' => 'Manon', 'last_name' => 'Mercier'],
            ['first_name' => 'Julien', 'last_name' => 'Dupont'],
            ['first_name' => 'Sarah', 'last_name' => 'Gautier'],
            ['first_name' => 'Romain', 'last_name' => 'Faure'],
            ['first_name' => 'Inès', 'last_name' => 'Robin'],
            ['first_name' => 'Nicolas', 'last_name' => 'Masson'],
            ['first_name' => 'Léa', 'last_name' => 'Henry'],
            ['first_name' => 'Hugo', 'last_name' => 'Chevalier'],
        ];

        $candidates = [];

        foreach ($candidatesData as $candidate) {
            $candidates[] = User::create([
                'first_name' => $candidate['first_name'],
                'last_name'  => $candidate['last_name'],
                'email'      => strtolower($candidate['first_name'] . '.' . $candidate['last_name']) . '@epitech-candidat.fr',
                'password'   => Hash::make('password123'),
                'role'       => UserRole::CANDIDATE,
            ]);
        }

        // 5. 8 Annonces de test (réparties entre les entreprises)

        $ads = [];

        $ads[] = Ad::create([
            'title'       => 'Développeur Fullstack Laravel / JS',
            'city'        => 'Rennes',
            'description' => 'Nous recherchons un développeur passionné pour concevoir nos APIs REST et interfaces JS.',
            'company_id'  => $company1->id,
            'category_id' => $tech->id,
            'salary'      => '40 000 €',
            'contract'    => 'CDI',
            'time'        => 'Temps plein',
        ]);

        $ads[] = Ad::create([
            'title'       => 'UI/UX Designer',
            'city'        => 'Paris',
            'description' => 'Conception de maquettes Figma et amélioration de l\'expérience utilisateur sur mobile.',
            'company_id'  => $company2->id,
            'category_id' => $design->id,
            'salary'      => '38 000 €',
            'contract'    => 'CDD',
            'time'        => 'Temps plein',
        ]);

        $ads[] = Ad::create([
            'title'       => 'Développeur Backend PHP / Symfony',
            'city'        => 'Lyon',
            'description' => 'Maintenance et évolution de notre architecture backend à fort trafic.',
            'company_id'  => $company1->id,
            'category_id' => $tech->id,
            'salary'      => '45 000 €',
            'contract'    => 'CDI',
            'time'        => 'Temps plein',
        ]);

        $ads[] = Ad::create([
            'title'       => 'Chef de Projet Marketing Digital',
            'city'        => 'Bordeaux',
            'description' => 'Piloter nos campagnes publicitaires et optimiser notre stratégie SEO/SEA.',
            'company_id'  => $company3->id,
            'category_id' => $marketing->id,
            'salary'      => '35 000 €',
            'contract'    => 'CDI',
            'time'        => 'Temps plein',
        ]);

        $ads[] = Ad::create([
            'title'       => 'Data Analyst Junior',
            'city'        => 'Nantes',
            'description' => 'Analyser les tendances de nos utilisateurs et créer des dashboards de suivi.',
            'company_id'  => $company5->id,
            'category_id' => $tech->id,
            'salary'      => '36 000 €',
            'contract'    => 'Alternance',
            'time'        => 'Temps partiel',
        ]);

        $ads[] = Ad::create([
            'title'       => 'Intégrateur Web Frontend',
            'city'        => 'Lille',
            'description' => 'Intégration de maquettes HTML/CSS/Tailwind responsive.',
            'company_id'  => $company4->id,
            'category_id' => $design->id,
            'salary'      => '32 000 €',
            'contract'    => 'CDD',
            'time'        => 'Temps plein',
        ]);

        $ads[] = Ad::create([
            'title'       => 'Growth Hacker',
            'city'        => 'Paris',
            'description' => 'Trouver de nouveaux leviers de croissance et d’acquisition client.',
            'company_id'  => $company3->id,
            'category_id' => $marketing->id,
            'salary'      => '42 000 €',
            'contract'    => 'CDI',
            'time'        => 'Temps plein',
        ]);

        $ads[] = Ad::create([
            'title'       => 'DevOps Engineer',
            'city'        => 'Toulouse',
            'description' => 'Gestion de notre infrastructure cloud, Docker et pipelines CI/CD.',
            'company_id'  => $company2->id,
            'category_id' => $tech->id,
            'salary'      => '52 000 €',
            'contract'    => 'CDI',
            'time'        => 'Temps plein',
        ]);
        // 6. Candidatures (Réponses aux annonces)
        // Remarque : Si ton modèle s'appelle différemment (ex: JobApplication), remplace Application::create()
        $messages = [
            "Bonjour, je suis très intéressé par votre offre et pense correspondre au profil recherché.",
            "Madame, Monsieur, voici ma candidature. Mon expérience correspond parfaitement à vos besoins.",
            "Passionné par ce domaine, je souhaite rejoindre vos équipes dès que possible.",
            "Bonjour, vous trouverez ci-joint mon CV et mes réalisations récentes pour appuyer ma candidature."
        ];

        // Exemple : Distribuer des candidatures sur les annonces
        foreach ($candidates as $key => $candidate) {
            // Chaque candidat postule 2 annonces
            $assignedAds = array_rand($ads, 2);

            foreach ($assignedAds as $adIndex) {
                // Si la table de pivot/candidature utilise d'autres noms de colonnes, adapte-les ici :
                Application::create([
                    'user_id' => $candidate->id,
                    'ad_id'   => $ads[$adIndex]->id,
                    'message' => $messages[array_rand($messages)],
                ]);
            }
        }
    }
}