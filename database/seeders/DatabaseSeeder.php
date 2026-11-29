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
                'phone' => '(312) 555-0215',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@sliceform.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0215',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@sliceform.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0215',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sliceform Deli Systems',
            'company_phone' => '(312) 555-0215',
            'company_email' => 'hello@sliceform.example',
            'whatsapp' => '13125550215',
            'service_area' => 'Chicago, Milwaukee, Indy & Midwest grocery chains',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Stainless Counter Section (lf)', 'sku' => 'DC-SS-LF', 'category' => 'fab', 'unit_cost' => 85, 'unit_price' => 240, 'stock_qty' => 40],
            ['name' => 'Refrigerated Case Module', 'sku' => 'DC-RC-1', 'category' => 'equipment', 'unit_cost' => 1200, 'unit_price' => 4200, 'stock_qty' => 12],
            ['name' => 'Sneeze Guard Kit', 'sku' => 'DC-SG-1', 'category' => 'hardware', 'unit_cost' => 90, 'unit_price' => 320, 'stock_qty' => 35],
            ['name' => 'Retrofit Bracket Pack', 'sku' => 'DC-RT-BRK', 'category' => 'hardware', 'unit_cost' => 40, 'unit_price' => 140, 'stock_qty' => 50],
            ['name' => 'Glass Door Pair', 'sku' => 'DC-GL-2', 'category' => 'parts', 'unit_cost' => 180, 'unit_price' => 620, 'stock_qty' => 20],
            ['name' => 'Install Crew Day', 'sku' => 'DC-INS-1', 'category' => 'service', 'unit_cost' => 450, 'unit_price' => 1400, 'stock_qty' => 999],
            ['name' => 'Commissioning Visit', 'sku' => 'DC-COM-1', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 780, 'stock_qty' => 999],
            ['name' => 'Freight Crate (unit)', 'sku' => 'DC-FRT-1', 'category' => 'logistics', 'unit_cost' => 60, 'unit_price' => 180, 'stock_qty' => 30],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Park', 'email' => 'helen@midwestgrocers.example', 'phone' => '(312) 555-3301', 'company' => 'Midwest Grocers', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60632', 'address' => '4100 S Pulaski'],
            ['name' => 'Omar Haddad', 'email' => 'omar@specialtycheese.example', 'phone' => '(414) 555-3310', 'company' => 'Specialty Cheese Co', 'city' => 'Milwaukee', 'state' => 'WI', 'zip' => '53202', 'address' => '200 E Wisconsin'],
            ['name' => 'Linda Cho', 'email' => 'linda@indyfresh.example', 'phone' => '(317) 555-3399', 'company' => 'Indy Fresh Markets', 'city' => 'Indianapolis', 'state' => 'IN', 'zip' => '46204', 'address' => '100 W Washington'],
            ['name' => 'Carlos Mendes', 'email' => 'carlos.mendes@example.com', 'phone' => '(312) 555-3188', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60614', 'address' => '2400 N Lincoln'],
            ['name' => 'Rita Nguyen', 'email' => 'rita@storeopeningsgc.example', 'phone' => '(312) 555-3177', 'company' => 'Store Openings GC', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60607', 'address' => '900 W Randolph'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => '24lf deli counter — Pulaski remodel', 'service_type' => 'custom', 'status' => 'scheduled', 'sq_ft' => 24, 'quoted_amount' => 18600],
            ['customer' => 1, 'title' => 'Refrigerated case bank — Milwaukee', 'service_type' => 'case', 'status' => 'in_progress', 'sq_ft' => 18, 'quoted_amount' => 41200],
            ['customer' => 2, 'title' => 'Sneeze guard package — Indy Fresh', 'service_type' => 'guard', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 3840],
            ['customer' => 3, 'title' => 'Retrofit kit — Lincoln Ave specialty', 'service_type' => 'retrofit', 'status' => 'completed', 'sq_ft' => 10, 'quoted_amount' => 5200, 'final_amount' => 5050],
            ['customer' => 4, 'title' => 'Field install + commission — Randolph GC', 'service_type' => 'install', 'status' => 'invoiced', 'sq_ft' => 30, 'quoted_amount' => 22000, 'final_amount' => 21400],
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
                    'notes' => 'Seeded demo job for Sliceform ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Site measure — Midwest Grocers'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'measure',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Install day 1 — Randolph GC'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'BOM Discipline Before the First Weld',
                'excerpt' => 'Drawings without parts lists create dock delays.',
                'cover' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Sliceform locks BOM and glass options before stainless is cut.",
            ],
            [
                'title' => 'Refrigerated Cases Need Temp Specs Early',
                'excerpt' => 'Late compressor changes rip up schedules.',
                'cover' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1200&q=80',
                'body' => "We document temp ranges and lighting before fabrication.",
            ],
            [
                'title' => 'Install Punch Lists That Close Store Openings',
                'excerpt' => 'GCs need signed temps, not just pretty counters.',
                'cover' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1200&q=80',
                'body' => "Commissioning visits log readings into the project record.",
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
            ['category' => 'issues', 'title' => 'Case temp high after install', 'body' => "1. Verify setpoint.
2. Check door seals.
3. Confirm airflow clearance.
4. Schedule commissioning revisit."],
            ['category' => 'issues', 'title' => 'Freight crate damaged on dock', 'body' => "Photo damage, open claim notes, stage replacement parts, update GC."],
            ['category' => 'guides', 'title' => 'Store opening install checklist', 'body' => "1. Confirm dock window.
2. Stage hardware kits.
3. Level and seal.
4. Commission temps.
5. Sign punch list."],
            ['category' => 'guides', 'title' => 'From drawing to commissioned counter', 'body' => "Measure.
Quote.
BOM.
Fab.
Crate.
Install.
Commission.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a build/install.
3. Schedule measure or install.
4. Track parts inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: builds, inventory, invoices, scheduling.
Staff: fab and field updates."],
            ['category' => 'troubleshoot', 'title' => 'Hardware kit shows zero mid-install', 'body' => "Transfer from shop stock, adjust inventory, create rush PO if needed."],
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
