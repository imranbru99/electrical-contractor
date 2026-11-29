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
                'phone' => '(919) 555-0142',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@arcboundelectric.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(919) 555-0142',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@arcboundelectric.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(919) 555-0142',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Arcbound Electric',
            'company_phone' => '(919) 555-0142',
            'company_email' => 'hello@arcboundelectric.example',
            'whatsapp' => '19195550142',
            'service_area' => 'Raleigh, Durham, Cary, Chapel Hill & Triangle NC',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Service Call Visit', 'sku' => 'EL-CALL', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Panel Upgrade Labor Day', 'sku' => 'EL-PANEL', 'category' => 'service', 'unit_cost' => 420, 'unit_price' => 1850, 'stock_qty' => 999],
            ['name' => 'EV Circuit Install', 'sku' => 'EL-EV', 'category' => 'service', 'unit_cost' => 280, 'unit_price' => 980, 'stock_qty' => 999],
            ['name' => '20A Breaker Pack', 'sku' => 'SUP-BRK20', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 120],
            ['name' => 'NM-B Wire Spool Credit', 'sku' => 'SUP-WIRE', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'GFCI Outlet Kit', 'sku' => 'SUP-GFCI', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 80],
            ['name' => 'Meter / Tester Kit (day)', 'sku' => 'EQ-TEST', 'category' => 'equipment', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 12],
            ['name' => 'Lighting Rough Day', 'sku' => 'EL-LIGHT', 'category' => 'service', 'unit_cost' => 320, 'unit_price' => 1200, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Devon Hale', 'email' => 'devon@example.com', 'phone' => '(919) 555-3301', 'company' => null, 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27601', 'address' => '210 Fayetteville St'],
            ['name' => 'Maya Ortiz', 'email' => 'maya@trianglebuilds.com', 'phone' => '(919) 555-3310', 'company' => 'Triangle Builds', 'city' => 'Cary', 'state' => 'NC', 'zip' => '27513', 'address' => '100 Kildaire Farm Rd'],
            ['name' => 'Noah Kim', 'email' => 'ops@durhamflats.com', 'phone' => '(919) 555-3399', 'company' => 'Durham Flats PM', 'city' => 'Durham', 'state' => 'NC', 'zip' => '27701', 'address' => '300 W Main St'],
            ['name' => 'Priya Nair', 'email' => 'priya.nair@example.com', 'phone' => '(919) 555-3188', 'company' => null, 'city' => 'Chapel Hill', 'state' => 'NC', 'zip' => '27514', 'address' => '140 Franklin St'],
            ['name' => 'Eli Brooks', 'email' => 'eli@oakridgehomes.org', 'phone' => '(919) 555-3177', 'company' => 'Oakridge Homes', 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27615', 'address' => '5400 Six Forks Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => '200A panel upgrade — Hale residence', 'service_type' => 'panel', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 4200],
            ['customer' => 1, 'title' => 'Kitchen remodel rough-in', 'service_type' => 'rewire', 'status' => 'in_progress', 'sq_ft' => 24, 'quoted_amount' => 6800],
            ['customer' => 2, 'title' => 'EV charger circuit — garage', 'service_type' => 'ev', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 980],
            ['customer' => 3, 'title' => 'Exterior lighting package', 'service_type' => 'lighting', 'status' => 'completed', 'sq_ft' => 14, 'quoted_amount' => 2100, 'final_amount' => 2050],
            ['customer' => 4, 'title' => 'Transfer switch — standby generator', 'service_type' => 'generator', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 1650, 'final_amount' => 1600],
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
                    'notes' => 'Seeded demo job for Arcbound ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2) : 0,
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
            ['title' => 'Consult — Hale panel'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Rough inspection prep — Triangle Builds'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'inspect',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'When a Panel Upgrade Beats Another Extension Cord',
                'excerpt' => 'Load math before convenience outlets.',
                'cover' => 'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Arcbound starts with a load review so EV chargers and kitchen circuits do not trip the main on a summer afternoon.",
            ],
            [
                'title' => 'EV Charger Installs: What Your Panel Must Handle',
                'excerpt' => 'Dedicated circuits need capacity — not hope.',
                'cover' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?auto=format&fit=crop&w=1200&q=80',
                'body' => "We confirm spare capacity and wire size before promising a Level 2 install date.",
            ],
            [
                'title' => 'How We Label Panels Clients Can Actually Read',
                'excerpt' => 'Mystery breakers waste weekend hours.',
                'cover' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every Arcbound panel leaves with a schedule that matches rooms and loads, stored on the job record.",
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
            ['category' => 'issues', 'title' => 'Breaker trips when HVAC and oven run', 'body' => "1. Note which breakers trip.
2. Schedule a load review.
3. Check shared neutrals and overloaded multi-wire circuits.
4. Quote panel or circuit corrections."],
            ['category' => 'issues', 'title' => 'Dead outlets after remodel', 'body' => "Verify box placement against plans, test continuity, and correct miswired devices before drywall closes."],
            ['category' => 'guides', 'title' => 'Homeowner prep for panel upgrade day', 'body' => "1. Clear access to the panel.
2. Note critical loads (fridge, medical).
3. Confirm pets secured.
4. Share gate codes with dispatch."],
            ['category' => 'guides', 'title' => 'From estimate to inspection', 'body' => "Walkthrough.
Load calc.
Permit.
Install.
Label.
Inspect.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create an electrical job.
3. Schedule consults.
4. Track wire and breakers.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field-facing records and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Breaker inventory low mid-week', 'body' => "Check open jobs holding stock. Return unused kits. Reorder common amperages if under threshold."],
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
