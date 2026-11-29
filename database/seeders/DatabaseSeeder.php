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
                'phone' => '(828) 555-0163',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@riverbloommidwifery.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(828) 555-0163',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'frontdesk@riverbloommidwifery.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(828) 555-0163',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Riverbloom Midwifery',
            'company_phone' => '(828) 555-0163',
            'company_email' => 'hello@riverbloommidwifery.example',
            'whatsapp' => '18285550163',
            'service_area' => 'Asheville, Hendersonville, Black Mountain, Weaverville & Buncombe County',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'New Client Consult', 'sku' => 'MW-CONSULT', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'Prenatal Visit', 'sku' => 'MW-PREN', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Birth Package Deposit', 'sku' => 'MW-BIRTH-DEP', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 2800, 'stock_qty' => 999],
            ['name' => 'Postpartum Checkup', 'sku' => 'MW-PP', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Birth Kit Restock', 'sku' => 'KIT-MW', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'Doppler Loan Day', 'sku' => 'EQ-DOP', 'category' => 'equipment', 'unit_cost' => 8, 'unit_price' => 20, 'stock_qty' => 12],
            ['name' => 'Lab Draw Supplies', 'sku' => 'SUP-LAB', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 0, 'stock_qty' => 100],
            ['name' => 'Education Packet', 'sku' => 'DOC-ED', 'category' => 'supplies', 'unit_cost' => 5, 'unit_price' => 15, 'stock_qty' => 80],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Hannah Brooks', 'email' => 'hannah@example.com', 'phone' => '(828) 555-3301', 'company' => null, 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28801', 'address' => '12 Battery Park Ave'],
            ['name' => 'Luis Mendoza', 'email' => 'luis@blueridgefamilies.org', 'phone' => '(828) 555-3310', 'company' => 'Blue Ridge Families', 'city' => 'Hendersonville', 'state' => 'NC', 'zip' => '28792', 'address' => '301 N Main St'],
            ['name' => 'Cara Nguyen', 'email' => 'ops@blackmountainbirth.com', 'phone' => '(828) 555-3399', 'company' => 'Black Mountain Birth Hub', 'city' => 'Black Mountain', 'state' => 'NC', 'zip' => '28711', 'address' => '100 W State St'],
            ['name' => 'Noah Adler', 'email' => 'noah.adler@example.com', 'phone' => '(828) 555-3188', 'company' => null, 'city' => 'Weaverville', 'state' => 'NC', 'zip' => '28787', 'address' => '15 N Main St'],
            ['name' => 'Elena Soto', 'email' => 'elena@buncombewell.org', 'phone' => '(828) 555-3177', 'company' => 'Buncombe Wellness', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28806', 'address' => '200 Haywood Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Prenatal continuity — Brooks', 'service_type' => 'prenatal', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 1920],
            ['customer' => 1, 'title' => 'Birth package — Mendoza', 'service_type' => 'birth', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 2800],
            ['customer' => 2, 'title' => 'Postpartum series — Nguyen', 'service_type' => 'postpartum', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 880],
            ['customer' => 3, 'title' => 'Collaborative plan — Adler', 'service_type' => 'collab', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 410, 'final_amount' => 400],
            ['customer' => 4, 'title' => 'Well-person visit — Soto', 'service_type' => 'wellperson', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 195, 'final_amount' => 190],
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
                    'notes' => 'Seeded demo job for Riverbloom ERP.',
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
            ['title' => 'Prenatal — Brooks 28w'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'prenatal',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Postpartum — Nguyen day 3'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'postpartum',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How Continuity Changes Prenatal Visits',
                'excerpt' => 'Same team, fewer retellings.',
                'cover' => 'https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1200&q=80',
                'body' => "Riverbloom keeps history and preferences on one chart so late-pregnancy visits build on prior conversations.",
            ],
            [
                'title' => 'What Transfer Pathways Should Include',
                'excerpt' => 'Clarity before urgency.',
                'cover' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1200&q=80',
                'body' => "We document hospital contacts and decision points while clients are still prenatal.",
            ],
            [
                'title' => 'Postpartum Checkups Beyond the Six-Week Mark',
                'excerpt' => 'Recovery is not a single appointment.',
                'cover' => 'https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1200&q=80',
                'body' => "Visit cadence covers early days and later follow-up so questions do not wait for a crowded clinic.",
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
            ['category' => 'issues', 'title' => 'Client needs urgent transfer during labor', 'body' => "1. Follow clinic transfer protocol.
2. Notify hospital contact.
3. Document times and vitals notes per protocol.
4. Update the care job."],
            ['category' => 'issues', 'title' => 'Prenatal labs delayed from partner lab', 'body' => "Reschedule draw, note the delay on the chart, and confirm results before the next visit."],
            ['category' => 'guides', 'title' => 'Prep for new-client midwifery consult', 'body' => "1. Bring prior OB records if available.
2. List medications and allergies.
3. Note preferred birth setting.
4. Arrive with insurance or self-pay questions."],
            ['category' => 'guides', 'title' => 'From enrollment to postpartum closeout', 'body' => "Consult.
Enrollment.
Prenatal series.
Birth.
Postpartum visits.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a care plan job.
3. Schedule prenatal and postpartum visits.
4. Track birth kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: care plans, inventory, invoices, scheduling.
Staff: front desk and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Birth kit inventory zero mid-month', 'body' => "Reconcile open birth jobs holding kits. Adjust after physical count. Restock supplies SKU."],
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
