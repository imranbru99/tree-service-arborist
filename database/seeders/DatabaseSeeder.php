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
                'phone' => '(503) 555-0320',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@canopywright.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0320',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'crew@canopywright.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0320',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Canopywright Tree Co',
            'company_phone' => '(503) 555-0320',
            'company_email' => 'hello@canopywright.example',
            'whatsapp' => '15035550320',
            'service_area' => 'Portland, Beaverton, Gresham & East Multnomah',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Chainsaw Bar Oil (gal)', 'sku' => 'ARB-OIL', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Chipper Day', 'sku' => 'SVC-CHIP', 'category' => 'equipment', 'unit_cost' => 220, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Stump Grind Hour', 'sku' => 'SVC-STUMP', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'Climbing Rope (replace)', 'sku' => 'ARB-ROPE', 'category' => 'gear', 'unit_cost' => 85, 'unit_price' => 0, 'stock_qty' => 12],
            ['name' => 'Pruning Visit', 'sku' => 'SVC-PRUNE', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Removal Day', 'sku' => 'SVC-REM', 'category' => 'service', 'unit_cost' => 450, 'unit_price' => 1800, 'stock_qty' => 999],
            ['name' => 'Storm Triage Visit', 'sku' => 'SVC-STORM', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Cabling Hardware Kit', 'sku' => 'CAB-KIT', 'category' => 'hardware', 'unit_cost' => 95, 'unit_price' => 0, 'stock_qty' => 15],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Park', 'email' => 'helen@laurelhurst.example', 'phone' => '(503) 555-0401', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '1800 SE Hawthorne Blvd'],
            ['name' => 'Greg Walsh', 'email' => 'greg@beavertonhoa.example', 'phone' => '(503) 555-0410', 'company' => 'Beaverton Oaks HOA', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4755 SW Griffith Dr'],
            ['name' => 'Maya Singh', 'email' => 'maya@greshamgreen.example', 'phone' => '(503) 555-0499', 'company' => 'Gresham Green PM', 'city' => 'Gresham', 'state' => 'OR', 'zip' => '97030', 'address' => '1333 NW Eastman Pkwy'],
            ['name' => 'Owen Blake', 'email' => 'owen@eastmoreland.example', 'phone' => '(503) 555-0488', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '3200 SE Woodstock Blvd'],
            ['name' => 'Tara Nguyen', 'email' => 'tara@multnomahlots.example', 'phone' => '(503) 555-0477', 'company' => 'Multnomah Lots LLC', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97206', 'address' => '8200 SE Foster Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Douglas fir prune — Laurelhurst', 'service_type' => 'prune', 'status' => 'scheduled', 'sq_ft' => 28, 'quoted_amount' => 980],
            ['customer' => 1, 'title' => 'Hazard maple removal — Beaverton', 'service_type' => 'removal', 'status' => 'in_progress', 'sq_ft' => 32, 'quoted_amount' => 2400],
            ['customer' => 2, 'title' => 'Stump grind — Eastmoreland', 'service_type' => 'stump', 'status' => 'quoted', 'sq_ft' => 24, 'quoted_amount' => 420],
            ['customer' => 3, 'title' => 'Storm hangers — Gresham Green', 'service_type' => 'storm', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 760, 'final_amount' => 740],
            ['customer' => 4, 'title' => 'Lot clear — Multnomah access', 'service_type' => 'clear', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 3200, 'final_amount' => 3200],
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
                    'notes' => 'Seeded demo job for Canopywright ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Removal drop-zone walk — Beaverton'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'walkthrough',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Prune start — Laurelhurst'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'prune',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[0]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Plan a Drop Zone',
                'excerpt' => 'Targets before saws.',
                'cover' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=1200&q=80',
                'body' => "Canopywright marks roofs, fences, and lines before sectional removals begin.",
            ],
            [
                'title' => 'Storm Triage After East Winds',
                'excerpt' => 'Access first.',
                'cover' => 'https://images.unsplash.com/photo-1513836279014-a89f7a76ae86?auto=format&fit=crop&w=1200&q=80',
                'body' => "Hazard hangers and drive blocks get priority over cosmetic cleanups.",
            ],
            [
                'title' => 'Stump Grind Timing That Works',
                'excerpt' => 'After the haul.',
                'cover' => 'https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Grind days follow chip-out so yards reopen without a second mess.",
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
            ['category' => 'issues', 'title' => 'Neighbor concerned about falling limbs', 'body' => "1. Share drop-zone plan.
2. Adjust rope plan if needed.
3. Pause when wind rises.
4. Document photos."],
            ['category' => 'issues', 'title' => 'Chipper delayed after removal', 'body' => "Leave tidy brush piles, rebook grind/chip, and notify owner of new window."],
            ['category' => 'guides', 'title' => 'Crew morning checklist', 'body' => "1. Inspect ropes.
2. Fuel saws.
3. Confirm targets.
4. Sync job notes."],
            ['category' => 'guides', 'title' => 'From estimate to grind', 'body' => "Walk.
Quote.
Prune or remove.
Chip.
Grind.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create tree jobs.
3. Schedule crews.
4. Track gear and stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Chipper day inventory conflict', 'body' => "Check overlapping jobs. Reassign equipment. Update appointments."],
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
