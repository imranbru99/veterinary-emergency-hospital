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
                'phone' => '(206) 555-0962',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@nightbayvet.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0962',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'er@nightbayvet.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0962',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nightbay Vet Emergency',
            'company_phone' => '(206) 555-0962',
            'company_email' => 'hello@nightbayvet.example',
            'whatsapp' => '12065550962',
            'service_area' => 'Seattle, Bellevue, Tacoma & Puget Sound',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Emergency Triage Exam', 'sku' => 'NB-TRI', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Critical Stabilization Block', 'sku' => 'NB-STAB', 'category' => 'service', 'unit_cost' => 140, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Overnight ICU Night', 'sku' => 'NB-ICU', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 890, 'stock_qty' => 999],
            ['name' => 'Trauma Surgery Window', 'sku' => 'NB-TRAU', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 2400, 'stock_qty' => 999],
            ['name' => 'Oxygen Concentrator Kit', 'sku' => 'NB-O2', 'category' => 'supplies', 'unit_cost' => 95, 'unit_price' => 0, 'stock_qty' => 12],
            ['name' => 'Emergency Drug Tray', 'sku' => 'NB-DRUG', 'category' => 'supplies', 'unit_cost' => 180, 'unit_price' => 0, 'stock_qty' => 20],
            ['name' => 'Toxicology Path Visit', 'sku' => 'NB-TOX', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 310, 'stock_qty' => 999],
            ['name' => 'Primary Callback Packet', 'sku' => 'NB-CB', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 55, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Blake', 'email' => 'nora@example.com', 'phone' => '(206) 555-3501', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98122', 'address' => '1410 E Pike St'],
            ['name' => 'Sam Ortiz', 'email' => 'ops@bellevuepet.example', 'phone' => '(206) 555-3510', 'company' => 'Bellevue Pet Day Clinic', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '100 108th Ave NE'],
            ['name' => 'Elena Park', 'email' => 'elena@tacomacare.example', 'phone' => '(206) 555-3599', 'company' => 'Tacoma Care Partners', 'city' => 'Tacoma', 'state' => 'WA', 'zip' => '98402', 'address' => '748 Market St'],
            ['name' => 'Dev Patel', 'email' => 'dev.patel@example.com', 'phone' => '(206) 555-3188', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98105', 'address' => '4500 University Way NE'],
            ['name' => 'Mia Chen', 'email' => 'mia@pugetsounder.example', 'phone' => '(206) 555-3177', 'company' => 'Puget Sound ER Net', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98109', 'address' => '200 Mercer St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Triage - Blake dog', 'service_type' => 'triage', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 165],
            ['customer' => 1, 'title' => 'Stabilization - Bellevue Pet', 'service_type' => 'stabilize', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 520],
            ['customer' => 2, 'title' => 'ICU night - Tacoma Care', 'service_type' => 'icu', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 890],
            ['customer' => 3, 'title' => 'Tox path - Patel', 'service_type' => 'tox', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 310, 'final_amount' => 310],
            ['customer' => 4, 'title' => 'Callback - Puget Sound ER Net', 'service_type' => 'callback', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 220, 'final_amount' => 220],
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
                    'notes' => 'Seeded demo job for Nightbay ERP.',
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
            ['title' => 'Triage - Blake'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'triage',
                'starts_at' => now()->addDays(1)->setTime(22, 0),
                'ends_at' => now()->addDays(1)->setTime(23, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'ICU rounds - Tacoma Care'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'icu',
                'starts_at' => now()->addDays(2)->setTime(2, 0),
                'ends_at' => now()->addDays(2)->setTime(3, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why ER Triage Needs Acuity on the Door Note',
                'excerpt' => 'A waiting room without acuity creates delay.',
                'cover' => 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=1200&q=80',
                'body' => "Nightbay keeps oxygen needs and vitals on one Seattle triage board.",
            ],
            [
                'title' => 'Overnight ICU Belongs Beside the Family Update',
                'excerpt' => 'A sticky note is not a round plan.',
                'cover' => 'https://images.unsplash.com/photo-1582750433449-648ed127bb54?auto=format&fit=crop&w=1200&q=80',
                'body' => "ICU jobs attach round cadence before the next callback.",
            ],
            [
                'title' => 'Primary Clinic Callbacks Should Not Wait Until Morning Fax',
                'excerpt' => 'Day clinics need discharge notes fast.',
                'cover' => 'https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1200&q=80',
                'body' => "Callback jobs flag when the home clinic needs the packet.",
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
            ['category' => 'issues', 'title' => 'Family cannot see next ICU round time', 'body' => "Open the ICU job, publish round cadence, and send the update."],
            ['category' => 'issues', 'title' => 'Oxygen kit missing on stabilization board', 'body' => "Pull the stabilization job, confirm kit issue, then restock."],
            ['category' => 'guides', 'title' => 'First ER arrival checklist', 'body' => "1. Call ahead if safe to do so.
2. Bring prior records if available.
3. Note toxins or trauma timeline.
4. Expect triage before full treatment."],
            ['category' => 'guides', 'title' => 'From triage to discharge', 'body' => "Triage.
Stabilization.
ICU or surgery.
Family updates.
Primary callback.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add ER clients.
2. Create triage cases.
3. Schedule ICU rounds.
4. Track emergency supplies.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: ER cases, inventory, invoices, scheduling.
Staff: triage desk and bed status."],
            ['category' => 'troubleshoot', 'title' => 'Emergency drug tray shows zero mid-shift', 'body' => "Reconcile issued trays against open cases, restock, and pause elective add-ons until counts match."],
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
    }
}
