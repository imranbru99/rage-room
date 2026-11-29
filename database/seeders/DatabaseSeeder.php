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
                'phone' => '(412) 555-0156',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@fracturehaus.example'],
            [
                'name' => 'Alex Rivera',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(412) 555-0156',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'hosts@fracturehaus.example'],
            [
                'name' => 'Jamie Frost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(412) 555-0156',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fracturehaus Rage Room',
            'company_phone' => '(412) 555-0156',
            'company_email' => 'hello@fracturehaus.example',
            'whatsapp' => '14125550156',
            'service_area' => 'Pittsburgh, Cranberry, Monroeville & Western Pennsylvania',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Solo Smash Session', 'sku' => 'RAGE-SOLO', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Duo Room Block', 'sku' => 'RAGE-DUO', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Group Smash Package', 'sku' => 'RAGE-GRP', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 360, 'stock_qty' => 999],
            ['name' => 'Themed Smash Kit Add-on', 'sku' => 'RAGE-KIT', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Private Buyout Hour', 'sku' => 'RAGE-BUY', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'PPE Coverall Pack', 'sku' => 'INV-PPE', 'category' => 'inventory', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Electronics Smash Bin', 'sku' => 'INV-ELEC', 'category' => 'inventory', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Corporate Stress Night', 'sku' => 'RAGE-CORP', 'category' => 'service', 'unit_cost' => 250, 'unit_price' => 780, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Riley Nash', 'email' => 'riley.nash@example.com', 'phone' => '(412) 555-8801', 'company' => null, 'city' => 'Pittsburgh', 'state' => 'PA', 'zip' => '15222', 'address' => '2100 Penn Ave'],
            ['name' => 'Morgan Lee', 'email' => 'morgan@steelcityhr.example', 'phone' => '(412) 555-8810', 'company' => 'Steel City HR Circle', 'city' => 'Pittsburgh', 'state' => 'PA', 'zip' => '15219', 'address' => '301 Grant St'],
            ['name' => 'Pat Quinn', 'email' => 'ops@cranberryclub.example', 'phone' => '(724) 555-8899', 'company' => 'Cranberry Social Club', 'city' => 'Cranberry Twp', 'state' => 'PA', 'zip' => '16066', 'address' => '20111 Route 19'],
            ['name' => 'Sam Ortiz', 'email' => 'sam.ortiz@example.com', 'phone' => '(412) 555-8188', 'company' => null, 'city' => 'Monroeville', 'state' => 'PA', 'zip' => '15146', 'address' => '200 Mall Blvd'],
            ['name' => 'Jordan Kim', 'email' => 'jordan@alleghenydevs.example', 'phone' => '(412) 555-8177', 'company' => 'Allegheny Devs Meetup', 'city' => 'Pittsburgh', 'state' => 'PA', 'zip' => '15212', 'address' => '1 Allegheny Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Solo session - Riley Nash', 'service_type' => 'solo', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 55],
            ['customer' => 1, 'title' => 'Corporate - Steel City HR', 'service_type' => 'corporate', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 780],
            ['customer' => 2, 'title' => 'Group package - Cranberry Club', 'service_type' => 'group', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 360],
            ['customer' => 3, 'title' => 'Duo - Sam Ortiz', 'service_type' => 'duo', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 95, 'final_amount' => 95],
            ['customer' => 4, 'title' => 'Buyout - Allegheny Devs', 'service_type' => 'buyout', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 650, 'final_amount' => 650],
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
                    'notes' => 'Seeded demo job for Fracturehaus ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2) : 0,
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
            ['title' => 'Smash session - Riley Nash'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'solo',
                'starts_at' => now()->addDays(1)->setTime(17, 0),
                'ends_at' => now()->addDays(1)->setTime(18, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Corporate night - Steel City HR'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'corporate',
                'starts_at' => now()->addDays(2)->setTime(18, 0),
                'ends_at' => now()->addDays(2)->setTime(20, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How Fracturehaus Fits PPE Fast',
                'excerpt' => 'Sizes before smash, every time.',
                'cover' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Hosts check helmets, gloves, and coveralls before the timer starts.',
            ],
            [
                'title' => 'Building Themed Smash Kits That Last',
                'excerpt' => 'Inventory beats improvisation.',
                'cover' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Electronics and glass kits are tracked so rooms stay stocked.',
            ],
            [
                'title' => 'Corporate Stress Nights Done Right',
                'excerpt' => 'Briefings keep energy safe.',
                'cover' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Facilitators set rules so teams leave energized, not injured.',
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
            ['category' => 'issues', 'title' => 'Guest without closed-toe shoes', 'body' => "1. Offer loaner shoes if available.
2. Otherwise reschedule.
3. Do not allow open-toe smash sessions.
4. Note the change on the Fracturehaus booking."],
            ['category' => 'issues', 'title' => 'Room not fully reset', 'body' => "Complete the reset checklist, restock themed kit, then open the next session."],
            ['category' => 'guides', 'title' => 'Prep for a group smash package', 'body' => "1. Confirm headcount.
2. Sign waivers early.
3. Wear closed-toe shoes.
4. Arrive 15 minutes early."],
            ['category' => 'guides', 'title' => 'From briefing to clean reset', 'body' => "Check in.
PPE fit.
Brief.
Smash.
Reset.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create smash sessions.
3. Track kit inventory.
4. Schedule buyouts.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: sessions, inventory, invoices, scheduling.
Staff: briefing and reset updates."],
            ['category' => 'troubleshoot', 'title' => 'Guest cannot find waiver link', 'body' => "Resend the booking email and confirm the correct party record."],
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