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
                'phone' => '(704) 555-0613',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@timberlane.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(704) 555-0613',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'showroom@timberlane.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(704) 555-0613',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Timberlane Home Co',
            'company_phone' => '(704) 555-0613',
            'company_email' => 'hello@timberlane.example',
            'whatsapp' => '17045550613',
            'service_area' => 'Charlotte, South End, Dilworth & Mecklenburg County',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Sectional — Floor Model', 'sku' => 'TL-SEC', 'category' => 'seating', 'unit_cost' => 680, 'unit_price' => 1899, 'stock_qty' => 6],
            ['name' => 'Sofa — 84in', 'sku' => 'TL-SOF84', 'category' => 'seating', 'unit_cost' => 420, 'unit_price' => 1299, 'stock_qty' => 8],
            ['name' => 'Dining Table — Oak', 'sku' => 'TL-DTBL', 'category' => 'dining', 'unit_cost' => 350, 'unit_price' => 999, 'stock_qty' => 5],
            ['name' => 'Dining Chair (each)', 'sku' => 'TL-DCHR', 'category' => 'dining', 'unit_cost' => 55, 'unit_price' => 189, 'stock_qty' => 24],
            ['name' => 'Queen Bed Frame', 'sku' => 'TL-QBED', 'category' => 'bedroom', 'unit_cost' => 280, 'unit_price' => 799, 'stock_qty' => 7],
            ['name' => 'Nightstand Pair', 'sku' => 'TL-NST', 'category' => 'bedroom', 'unit_cost' => 120, 'unit_price' => 349, 'stock_qty' => 10],
            ['name' => 'Fabric Swatch Kit', 'sku' => 'TL-SWCH', 'category' => 'ops', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Delivery Crew Day Slot', 'sku' => 'TL-DEL', 'category' => 'ops', 'unit_cost' => 90, 'unit_price' => 149, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Priya Nair', 'email' => 'priya@example.com', 'phone' => '(704) 555-4401', 'company' => null, 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28209', 'address' => '4100 Park Rd'],
            ['name' => 'Evan Cole', 'email' => 'evan@dilworthlofts.example', 'phone' => '(704) 555-4410', 'company' => 'Dilworth Lofts', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28203', 'address' => '1600 East Blvd'],
            ['name' => 'Maya Ortiz', 'email' => 'ops@southendoffice.example', 'phone' => '(704) 555-4499', 'company' => 'South End Office', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28203', 'address' => '2000 South Blvd'],
            ['name' => 'Noah Kim', 'email' => 'noah.kim@example.com', 'phone' => '(704) 555-4188', 'company' => null, 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28207', 'address' => '900 Providence Rd'],
            ['name' => 'Elena Brooks', 'email' => 'elena@meckrealty.example', 'phone' => '(704) 555-4177', 'company' => 'Meck Realty Staging', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28204', 'address' => '700 E Trade St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Sectional + delivery — Nair', 'service_type' => 'sofa', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 2048],
            ['customer' => 1, 'title' => 'Dining set — Dilworth Lofts', 'service_type' => 'dining', 'status' => 'in_progress', 'sq_ft' => 7, 'quoted_amount' => 2133],
            ['customer' => 2, 'title' => 'Design consult — South End', 'service_type' => 'consult', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 120],
            ['customer' => 3, 'title' => 'Queen suite — Kim', 'service_type' => 'bedroom', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 1497, 'final_amount' => 1450],
            ['customer' => 4, 'title' => 'Special fabric sofa — Meck Realty', 'service_type' => 'special', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 2400, 'final_amount' => 2400],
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
                    'notes' => 'Seeded demo job for Timberlane ERP.',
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
            ['title' => 'Delivery — Nair sectional'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Design consult — South End'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Delivery Windows That Match Warehouse Reality',
                'excerpt' => 'Showroom promises fail when crews are overbooked.',
                'cover' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=1200&q=80',
                'body' => "Timberlane books delivery against capacity so Charlotte customers get honest windows.",
            ],
            [
                'title' => 'Fabric Notes Save Remakes',
                'excerpt' => 'Memory is not a finish code.',
                'cover' => 'https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=1200&q=80',
                'body' => "We store swatch decisions on the order so warehouse picks match the floor.",
            ],
            [
                'title' => 'Special Orders Without Mystery Lead Times',
                'excerpt' => 'Deposits deserve visibility.',
                'cover' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Special-order tickets track lead time until the piece is ready for delivery.",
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
            ['category' => 'issues', 'title' => 'Delivery window missed', 'body' => "Check crew schedule. Reschedule in Appointments. Notify customer from order notes."],
            ['category' => 'issues', 'title' => 'Fabric arrived different than sample', 'body' => "Compare ticket finish codes. Hold delivery. Escalate to manager for remake or credit."],
            ['category' => 'guides', 'title' => 'Prep for white-glove delivery', 'body' => "1. Clear pathway.
2. Measure elevators/doors.
3. Confirm parking.
4. Be home for the window."],
            ['category' => 'guides', 'title' => 'From consult to delivery', 'body' => "Consult.
Quote.
Deposit.
Warehouse pick.
Delivery.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create furniture orders.
3. Schedule deliveries.
4. Track floor and warehouse stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: floor notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Floor model sold but ERP still shows stock', 'body' => "Close the order ticket. Adjust stock_qty. Update showroom tags."],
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
