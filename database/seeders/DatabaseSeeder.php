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
                'phone' => '(843) 555-0194',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@vowlight.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(843) 555-0194',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'studio@vowlight.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(843) 555-0194',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Vowlight Studio',
            'company_phone' => '(843) 555-0194',
            'company_email' => 'hello@vowlight.example',
            'whatsapp' => '18435550194',
            'service_area' => 'Charleston, Mount Pleasant, Kiawah & Lowcountry venues',
            'tax_rate' => '9.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Full-Day Coverage', 'sku' => 'WP-FULL-DAY', 'category' => 'service', 'unit_cost' => 2200, 'unit_price' => 4800, 'stock_qty' => 40],
            ['name' => 'Engagement Session', 'sku' => 'WP-ENGAGE', 'category' => 'service', 'unit_cost' => 350, 'unit_price' => 750, 'stock_qty' => 50],
            ['name' => 'Second Shooter Day', 'sku' => 'WP-SECOND', 'category' => 'service', 'unit_cost' => 600, 'unit_price' => 1200, 'stock_qty' => 30],
            ['name' => 'Heirloom Album Design', 'sku' => 'WP-ALBUM', 'category' => 'service', 'unit_cost' => 450, 'unit_price' => 980, 'stock_qty' => 35],
            ['name' => 'Flash Kit Rental', 'sku' => 'WP-FLASH', 'category' => 'gear', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 12],
            ['name' => 'Print Proof Pack', 'sku' => 'WP-PRINT', 'category' => 'supplies', 'unit_cost' => 30, 'unit_price' => 70, 'stock_qty' => 80],
            ['name' => 'Elopement Package', 'sku' => 'WP-ELOPE', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 1900, 'stock_qty' => 25],
            ['name' => 'Sneak Peek Rush', 'sku' => 'WP-SNEAK', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 320, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Hannah & Cole Reed', 'email' => 'hannah@reedwedding.example', 'phone' => '(843) 555-3301', 'company' => null, 'city' => 'Charleston', 'state' => 'SC', 'zip' => '29401', 'address' => '40 Calhoun St'],
            ['name' => 'Maya Chen', 'email' => 'maya@mtpleasantplans.example', 'phone' => '(843) 555-3310', 'company' => 'Mt Pleasant Plans', 'city' => 'Mount Pleasant', 'state' => 'SC', 'zip' => '29464', 'address' => '1001 Johnnie Dodds Blvd'],
            ['name' => 'Elena Vargas', 'email' => 'elena@kiawahvenue.example', 'phone' => '(843) 555-3399', 'company' => 'Kiawah Venue Co', 'city' => 'Kiawah Island', 'state' => 'SC', 'zip' => '29455', 'address' => '1 Sanctuary Beach Dr'],
            ['name' => 'Jordan Blake', 'email' => 'jordan.blake@example.com', 'phone' => '(843) 555-3388', 'company' => null, 'city' => 'Charleston', 'state' => 'SC', 'zip' => '29403', 'address' => '200 King St'],
            ['name' => 'Sofia Patel', 'email' => 'sofia@lowcountryevents.example', 'phone' => '(843) 555-3377', 'company' => 'Lowcountry Events', 'city' => 'Charleston', 'state' => 'SC', 'zip' => '29407', 'address' => '1700 Sam Rittenberg Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Full-day wedding — Reed', 'service_type' => 'full', 'status' => 'scheduled', 'sq_ft' => 10, 'quoted_amount' => 4800],
            ['customer' => 1, 'title' => 'Engagement — Mt Pleasant Plans', 'service_type' => 'engagement', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 750],
            ['customer' => 2, 'title' => 'Second shooter — Kiawah Venue', 'service_type' => 'second', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 1200],
            ['customer' => 3, 'title' => 'Elopement — Blake', 'service_type' => 'elopement', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 1900, 'final_amount' => 1900],
            ['customer' => 4, 'title' => 'Album — Lowcountry Events client', 'service_type' => 'album', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 980, 'final_amount' => 980],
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
                    'notes' => 'Seeded demo job for Vowlight ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.00/100), 2) : 0,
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
            ['title' => 'Wedding consult — Reed'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Engagement shoot — Chen'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'shoot',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(18, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Wedding Timelines Photographers Can Keep',
                'excerpt' => 'Map getting ready first.',
                'cover' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1200&q=80',
                'body' => "Vowlight builds coverage against ceremony and venue windows so couples are not rushed between rooms.",
            ],
            [
                'title' => 'Albums Without Version Chaos',
                'excerpt' => 'One job card for design.',
                'cover' => 'https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Album rounds live next to the gallery so selects stay consistent.",
            ],
            [
                'title' => 'Second Shooters Who Know the Floor Plan',
                'excerpt' => 'Share the timeline early.',
                'cover' => 'https://images.unsplash.com/photo-1606216794074-735e91aa2c92?auto=format&fit=crop&w=1200&q=80',
                'body' => "Second shooters receive the same map as the lead before the weekend.",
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
            ['category' => 'issues', 'title' => 'Ceremony running 30 minutes late', 'body' => "1. Adjust cocktail-hour coverage.
2. Protect family formal block.
3. Notify second shooter.
4. Log the change on the job."],
            ['category' => 'issues', 'title' => 'Gallery selects delayed by travel week', 'body' => "Send a sneak peek, publish a new delivery date, then clear the queue."],
            ['category' => 'guides', 'title' => 'Prep for your Vowlight wedding day', 'body' => "1. Share final timeline.
2. Confirm family formals list.
3. Pack emergency kit notes.
4. Introduce us to the planner."],
            ['category' => 'guides', 'title' => 'From date hold to album delivery', 'body' => "Hold.
Contract.
Engagement.
Wedding.
Gallery.
Album.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add couples.
2. Create a wedding job.
3. Schedule engagement.
4. Track kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: weddings, inventory, invoices, scheduling.
Staff: shoot notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Flash kit inventory shows zero', 'body' => "Return kits after wedding weekends. Adjust after count. Check open jobs holding gear."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
