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
                'phone' => '(480) 555-0312',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@keystonepour.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(480) 555-0312',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@keystonepour.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(480) 555-0312',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Keystonepour Masonry',
            'company_phone' => '(480) 555-0312',
            'company_email' => 'hello@keystonepour.example',
            'whatsapp' => '14805550312',
            'service_area' => 'Phoenix, Scottsdale, Tempe, Mesa & East Valley',
            'tax_rate' => '8.6',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'CMU Block (8x8x16)', 'sku' => 'MAS-CMU-8', 'category' => 'block', 'unit_cost' => 1.4, 'unit_price' => 3.2, 'stock_qty' => 1200],
            ['name' => 'Face Brick Bundle (500)', 'sku' => 'MAS-BRK-500', 'category' => 'brick', 'unit_cost' => 180, 'unit_price' => 420, 'stock_qty' => 24],
            ['name' => 'Ready-Mix Ticket (yd)', 'sku' => 'CON-RMX-YD', 'category' => 'concrete', 'unit_cost' => 95, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Color Hardener Bag', 'sku' => 'CON-CLR-1', 'category' => 'decorative', 'unit_cost' => 28, 'unit_price' => 65, 'stock_qty' => 40],
            ['name' => 'Release Agent Pail', 'sku' => 'CON-REL-1', 'category' => 'decorative', 'unit_cost' => 22, 'unit_price' => 55, 'stock_qty' => 30],
            ['name' => 'Rebar #4 Stick', 'sku' => 'MAS-RBR-4', 'category' => 'steel', 'unit_cost' => 6, 'unit_price' => 14, 'stock_qty' => 400],
            ['name' => 'Mortar Mix Bag', 'sku' => 'MAS-MRT-1', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 18, 'stock_qty' => 200],
            ['name' => 'Form Stake Bundle', 'sku' => 'CON-FRM-1', 'category' => 'forms', 'unit_cost' => 15, 'unit_price' => 0, 'stock_qty' => 80],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Diego Alvarez', 'email' => 'diego@sonorangc.example', 'phone' => '(480) 555-5501', 'company' => 'Sonoran GC', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85016', 'address' => '2425 E Camelback'],
            ['name' => 'Helen Park', 'email' => 'helen.park@example.com', 'phone' => '(480) 555-5510', 'company' => null, 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7300 E Indian School'],
            ['name' => 'Jamal Reeves', 'email' => 'jamal@tempelots.example', 'phone' => '(480) 555-5599', 'company' => 'Tempe Lot Builds', 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '200 E 5th St'],
            ['name' => 'Sofia Nguyen', 'email' => 'sofia.nguyen@example.com', 'phone' => '(480) 555-5188', 'company' => null, 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '120 N Center St'],
            ['name' => 'Brett Hogan', 'email' => 'brett@eastvalleypm.example', 'phone' => '(602) 555-5177', 'company' => 'East Valley PM', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85008', 'address' => '3800 E Washington'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'CMU screen wall — Sonoran GC', 'service_type' => 'block', 'status' => 'scheduled', 'sq_ft' => 2400, 'quoted_amount' => 18600],
            ['customer' => 1, 'title' => 'Stamped patio — Park residence', 'service_type' => 'stamped', 'status' => 'in_progress', 'sq_ft' => 680, 'quoted_amount' => 9200],
            ['customer' => 2, 'title' => 'Driveway flatwork — Tempe Lots', 'service_type' => 'flatwork', 'status' => 'quoted', 'sq_ft' => 1200, 'quoted_amount' => 7800],
            ['customer' => 3, 'title' => 'Brick veneer entry — Nguyen', 'service_type' => 'brick', 'status' => 'completed', 'sq_ft' => 420, 'quoted_amount' => 6400, 'final_amount' => 6200],
            ['customer' => 4, 'title' => 'Retaining wall — East Valley PM', 'service_type' => 'retaining', 'status' => 'invoiced', 'sq_ft' => 90, 'quoted_amount' => 15400, 'final_amount' => 15100],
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
                    'notes' => 'Seeded demo job for Keystonepour ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.6/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.6/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.6/100), 2) : 0,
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
            ['title' => 'Pour — Park stamped patio'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'pour',
                'starts_at' => now()->addDays(1)->setTime(5, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Layout — Sonoran CMU wall'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'layout',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(9, 0),
                'status' => 'confirmed',
                'location' => $customers[0]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Summer Pour Windows in Phoenix',
                'excerpt' => 'Heat changes everything.',
                'cover' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Keystonepour schedules early pours and wet cures so East Valley slabs do not flash-set.",
            ],
            [
                'title' => 'Why Pour Tickets Belong on the Job',
                'excerpt' => 'Mystery mix kills warranties.',
                'cover' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80',
                'body' => "Slump, plant, and weather notes live with the invoice.",
            ],
            [
                'title' => 'Retaining Walls Need Drainage Notes',
                'excerpt' => 'Water finds weak joints.',
                'cover' => 'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=1200&q=80',
                'body' => "We store pipe, gravel, and weep details before backfill.",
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
            ['category' => 'issues', 'title' => 'Slab cracking early', 'body' => "1. Review pour ticket.
2. Check joint spacing.
3. Confirm cure method.
4. Schedule repair scope."],
            ['category' => 'issues', 'title' => 'Brick efflorescence', 'body' => "Photograph, dry-brush, check drainage, adjust sealing plan."],
            ['category' => 'guides', 'title' => 'Pre-pour checklist', 'body' => "1. Forms true.
2. Steel tied.
3. Weather ok.
4. Ticket confirmed."],
            ['category' => 'guides', 'title' => 'From quote to cure', 'body' => "Site visit.
Quote.
Deposit.
Pour.
Cure hold.
Punch.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a pour/wall job.
3. Schedule layout/pour.
4. Track block and mix inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Inventory shows zero mortar bags', 'body' => "Restock yard, adjust after count, check open brick jobs."],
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
