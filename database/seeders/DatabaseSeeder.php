<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(540) 555-0194',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@saddlegateriding.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(540) 555-0194',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@saddlegateriding.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(540) 555-0194',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Saddlegate Riding Academy',
            'company_phone' => '(540) 555-0194',
            'company_email' => 'hello@saddlegateriding.example',
            'whatsapp' => '15405550194',
            'service_area' => 'Middleburg, Upperville, The Plains, Warrenton & Northern Virginia hunt country',
            'tax_rate' => '5.30',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Assessment Ride', 'sku' => 'RL-ASSESS', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Group Lesson', 'sku' => 'RL-GROUP', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Private Lesson', 'sku' => 'RL-PRIV', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => '8-Lesson Package', 'sku' => 'RL-PKG8', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Show Coaching Day', 'sku' => 'RL-SHOW', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'School Horse Lease Ride', 'sku' => 'RL-LEASE', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 90, 'stock_qty' => 999],
            ['name' => 'Helmet Loaner (day)', 'sku' => 'EQ-HELM', 'category' => 'equipment', 'unit_cost' => 2, 'unit_price' => 8, 'stock_qty' => 25],
            ['name' => 'Grooming Kit Lesson', 'sku' => 'SUP-GRM', 'category' => 'supplies', 'unit_cost' => 5, 'unit_price' => 18, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Pryor', 'email' => 'helen@example.com', 'phone' => '(540) 555-3301', 'company' => null, 'city' => 'Middleburg', 'state' => 'VA', 'zip' => '20117', 'address' => '10 E Washington St'],
            ['name' => 'James Whit', 'email' => 'james@piedmontponyclub.org', 'phone' => '(540) 555-3310', 'company' => 'Piedmont Pony Club', 'city' => 'Upperville', 'state' => 'VA', 'zip' => '20184', 'address' => '200 Main St'],
            ['name' => 'Sofia Lange', 'email' => 'ops@plainsfamily.com', 'phone' => '(540) 555-3399', 'company' => 'The Plains Family', 'city' => 'The Plains', 'state' => 'VA', 'zip' => '20198', 'address' => '50 Main St'],
            ['name' => 'Brett Nolan', 'email' => 'brett.nolan@example.com', 'phone' => '(540) 555-3188', 'company' => null, 'city' => 'Warrenton', 'state' => 'VA', 'zip' => '20186', 'address' => '30 Culpeper St'],
            ['name' => 'Ivy Chen', 'email' => 'ivy@oakandpine.org', 'phone' => '(540) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Middleburg', 'state' => 'VA', 'zip' => '20117', 'address' => '5 N Madison'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Assessment — Pryor junior', 'service_type' => 'assess', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 75],
            ['customer' => 1, 'title' => 'Group package — Whit pony', 'service_type' => 'group', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 480],
            ['customer' => 2, 'title' => 'Private seat work — Lange', 'service_type' => 'private', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 380],
            ['customer' => 3, 'title' => 'Show coaching — Nolan', 'service_type' => 'show', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 220, 'final_amount' => 220],
            ['customer' => 4, 'title' => 'Adult intensive — Chen', 'service_type' => 'intensive', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 540, 'final_amount' => 530],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Saddlegate ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (5.30/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+5.30/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+5.30/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Assessment — Pryor'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'assess',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Group lesson — Whit package'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'group',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Assessment Rides Matter',
                'excerpt' => 'Buying an eight-pack before placement wastes time and confidence.',
                'cover' => 'https://images.unsplash.com/photo-1511886929837-354d827aa814?auto=format&fit=crop&w=1200&q=80',
                'body' => "Saddlegate places riders by seat and nerves so the first month feels productive.",
            ],
            [
                'title' => 'Protecting School Horses from Overwork',
                'excerpt' => 'Favorite mounts need workload caps.',
                'cover' => 'https://images.unsplash.com/photo-1566251037378-85b29b629f63?auto=format&fit=crop&w=1200&q=80',
                'body' => "We track lesson counts per horse so schooling stays fair across the string.",
            ],
            [
                'title' => 'Adult Beginners in Hunt Country',
                'excerpt' => 'Progress is real when scheduling respects work weeks.',
                'cover' => 'https://images.unsplash.com/photo-1553284965-83fd3e82fa5a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Intensives and evening blocks help adults build balance without weekend-only chaos.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Rider nervous after canter intro', 'body' => "1. Return to balance work at trot.
2. Shorten sessions.
3. Match a quieter school horse.
4. Update progress notes."],
            ['category' => 'issues', 'title' => 'Missed lesson cancellation', 'body' => "Follow package policy, offer makeup if allowed, and adjust the invoice line."],
            ['category' => 'guides', 'title' => 'What to wear to an assessment', 'body' => "1. ASTM/SEI helmet.
2. Boots with heel.
3. Comfortable fitted pants.
4. Arrive 15 minutes early."],
            ['category' => 'guides', 'title' => 'From assessment to first package', 'body' => "Assess.
Place.
Package purchase.
Recurring slot.
Progress notes."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add riders/families.
2. Create lesson packages.
3. Schedule rides.
4. Track school-horse workload.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: riders, packages, invoices, scheduling.
Staff: lesson-facing appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'School horse overbooked same day', 'body' => "Check workload cap on the horse record. Move overflow riders. Update appointments."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
