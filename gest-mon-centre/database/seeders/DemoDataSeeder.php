<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Center;
use App\Models\Member;
use App\Models\SubscriptionType;
use App\Models\Subscription;
use App\Models\Room;
use App\Models\Session;
use App\Models\User;
use App\Models\Invoice;
use Faker\Factory as Faker;

/**
 * Seeder pour les données de démonstration
 */
class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('fr_FR');

        // Création de 2 centres
        $centers = [];
        for ($i = 0; $i < 2; $i++) {
            $center = Center::create([
                'name' => $i === 0 ? 'Centre Sportif Principal' : 'Centre Culturel Annexe',
                'slug' => Center::generateSlug($i === 0 ? 'Centre Sportif Principal' : 'Centre Culturel Annexe'),
                'address' => $faker->address(),
                'phone' => $faker->phoneNumber(),
                'email' => $faker->companyEmail(),
                'theme_color' => $i === 0 ? '#3B82F6' : '#10B981',
                'opening_hours' => [
                    'monday' => ['09:00-21:00'],
                    'tuesday' => ['09:00-21:00'],
                    'wednesday' => ['09:00-21:00'],
                    'thursday' => ['09:00-21:00'],
                    'friday' => ['09:00-21:00'],
                    'saturday' => ['10:00-18:00'],
                    'sunday' => [],
                ],
            ]);
            $centers[] = $center;
        }

        $this->command->info('Centres créés : ' . count($centers));

        // Création de salles par centre
        foreach ($centers as $center) {
            for ($i = 0; $i < 3; $i++) {
                Room::create([
                    'center_id' => $center->id,
                    'name' => "Salle " . chr(65 + $i),
                    'description' => $faker->sentence(),
                    'capacity' => $faker->numberBetween(10, 50),
                    'equipment' => $faker->randomElements(['projecteur', 'tableau blanc', 'sonorisation', 'climatisation', 'miroirs']),
                    'color' => $faker->hexColor(),
                ]);
            }
        }

        $this->command->info('Salles créées');

        // Création de types d'abonnement par centre
        foreach ($centers as $center) {
            SubscriptionType::create([
                'center_id' => $center->id,
                'name' => 'Abonnement Mensuel',
                'description' => 'Accès illimité pendant 1 mois',
                'duration_value' => 1,
                'duration_unit' => 'month',
                'price' => 49.99,
                'sessions_included' => null,
            ]);

            SubscriptionType::create([
                'center_id' => $center->id,
                'name' => 'Abonnement Trimestriel',
                'description' => 'Accès illimité pendant 3 mois',
                'duration_value' => 3,
                'duration_unit' => 'month',
                'price' => 129.99,
                'sessions_included' => null,
            ]);

            SubscriptionType::create([
                'center_id' => $center->id,
                'name' => 'Pack 10 Séances',
                'description' => '10 séances à utiliser dans l\'année',
                'duration_value' => 1,
                'duration_unit' => 'year',
                'price' => 99.99,
                'sessions_included' => 10,
            ]);
        }

        $this->command->info('Types d\'abonnement créés');

        // Création de membres par centre
        foreach ($centers as $center) {
            for ($i = 0; $i < 20; $i++) {
                $member = Member::create([
                    'center_id' => $center->id,
                    'civility' => $faker->randomElement(['M.', 'Mme']),
                    'first_name' => $faker->firstName(),
                    'last_name' => $faker->lastName(),
                    'gender' => $faker->randomElement(['M', 'F']),
                    'birth_date' => $faker->dateTimeBetween('-40 years', '-18 years'),
                    'email' => $faker->unique()->safeEmail(),
                    'phone' => $faker->phoneNumber(),
                    'address' => $faker->address(),
                    'status' => $faker->randomElement(['active', 'active', 'active', 'inactive']),
                    'registered_at' => $faker->dateTimeBetween('-1 year', 'now'),
                ]);

                // Création d'un abonnement pour le membre
                $subscriptionType = $center->subscriptionTypes()->inRandomOrder()->first();
                $startDate = $faker->dateTimeBetween('-3 months', 'now');
                $endDate = clone $startDate;
                
                match ($subscriptionType->duration_unit) {
                    'month' => $endDate->modify("+{$subscriptionType->duration_value} months"),
                    'week' => $endDate->modify("+{$subscriptionType->duration_value} weeks"),
                    'year' => $endDate->modify("+{$subscriptionType->duration_value} years"),
                    default => $endDate->modify("+{$subscriptionType->duration_value} days"),
                };

                $subscription = Subscription::create([
                    'member_id' => $member->id,
                    'subscription_type_id' => $subscriptionType->id,
                    'starts_at' => $startDate,
                    'ends_at' => $endDate,
                    'status' => $endDate > now() ? 'active' : 'expired',
                    'auto_renew' => $faker->boolean(30),
                    'sessions_consumed' => $subscriptionType->sessions_included ? $faker->numberBetween(0, $subscriptionType->sessions_included) : 0,
                ]);

                // Création d'une facture pour l'abonnement
                Invoice::create([
                    'center_id' => $center->id,
                    'subscription_id' => $subscription->id,
                    'member_id' => $member->id,
                    'invoice_number' => Invoice::generateInvoiceNumber(),
                    'total' => $subscriptionType->price,
                    'status' => $faker->randomElement(['paid', 'paid', 'paid', 'pending']),
                    'issued_at' => $startDate,
                    'due_at' => (clone $startDate)->modify('+30 days'),
                    'paid_at' => $faker->boolean(70) ? $faker->dateTimeBetween($startDate, now()) : null,
                ]);
            }
        }

        $this->command->info('Membres et abonnements créés');

        // Création de séances
        foreach ($centers as $center) {
            $rooms = $center->rooms;
            $users = User::where('center_id', $center->id)->get();
            
            for ($i = 0; $i < 10; $i++) {
                $startTime = $faker->dateTimeBetween('now', '+1 month');
                $endTime = clone $startTime;
                $endTime->modify('+1 hour');

                Session::create([
                    'center_id' => $center->id,
                    'room_id' => $rooms->random()->id,
                    'instructor_id' => $users->isNotEmpty() ? $users->random()->id : null,
                    'title' => $faker->randomElement(['Cours de Yoga', 'Entraînement Cardio', 'Pilates', 'CrossFit', 'Danse']),
                    'description' => $faker->sentence(),
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'capacity' => $faker->numberBetween(10, 30),
                    'type' => $faker->randomElement(['collective', 'individual', 'event']),
                ]);
            }
        }

        $this->command->info('Séances créées');
        $this->command->info('Seeding terminé avec succès !');
    }
}
