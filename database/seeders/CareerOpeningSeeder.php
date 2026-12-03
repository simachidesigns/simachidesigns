<?php

namespace Database\Seeders;

use App\Models\Opening;
use Illuminate\Database\Seeder;

class CareerOpeningSeeder extends Seeder
{
    public function run(): void
    {
        $openings = [

            // 01. SALES
            [
                'slug' => 'sales-business-development-executive',
                'department' => 'Sales',
                'title' => 'Sales Executive / Business Development Executive',

                'summary' => 'Develop client relationships, identify new business opportunities and promote Simachi Design & Build solutions to prospective clients.',

                'responsibilities' => implode("\n", [
                    'Identify and develop new business opportunities.',
                    'Connect with prospective clients and understand their requirements.',
                    'Present company services, proposals and project solutions.',
                    'Prepare quotations and coordinate with internal teams.',
                    'Follow up on leads, negotiations and client enquiries.',
                    'Maintain client relationships and sales records.',
                ]),

                'qualifications' => 'Strong communication, presentation and negotiation skills. Experience in sales, interior design, architecture, construction or project-based business is preferred.',

                'is_open' => true,
            ],

            // 02. IT
            [
                'slug' => 'it-technical-support-executive',
                'department' => 'IT',
                'title' => 'IT Executive / IT Support Engineer',

                'summary' => 'Support the company’s IT infrastructure and ensure reliable technology, connectivity and day-to-day technical operations.',

                'responsibilities' => implode("\n", [
                    'Provide technical support to employees.',
                    'Maintain computers, laptops, printers and office equipment.',
                    'Manage email accounts, software installations and user access.',
                    'Troubleshoot network, internet and connectivity issues.',
                    'Maintain IT assets, backups and system documentation.',
                    'Coordinate with external vendors for technical support.',
                ]),

                'qualifications' => 'Knowledge of Windows systems, Microsoft 365, networking, hardware troubleshooting, email administration and IT asset management.',

                'is_open' => true,
            ],

            // 03. ACCOUNTS
            [
                'slug' => 'accounts-finance-executive',
                'department' => 'Accounts',
                'title' => 'Accounts Executive / Finance Assistant',

                'summary' => 'Support financial operations through accurate bookkeeping, invoice processing, payment coordination and financial record management.',

                'responsibilities' => implode("\n", [
                    'Maintain daily accounting and financial records.',
                    'Prepare and process invoices, bills and payment documents.',
                    'Manage accounts payable and accounts receivable.',
                    'Reconcile bank statements and vendor accounts.',
                    'Maintain expense records and supporting documentation.',
                    'Assist with GST, TDS and statutory documentation.',
                ]),

                'qualifications' => 'Knowledge of accounting principles, Excel, Tally or similar accounting software, reconciliations and financial documentation.',

                'is_open' => true,
            ],

            // 04. DOCUMENTATION
            [
                'slug' => 'documentation-project-coordinator',
                'department' => 'Documentation',
                'title' => 'Documentation Executive / Project Coordinator',

                'summary' => 'Maintain organised project documentation and coordinate information between design, execution, procurement and management teams.',

                'responsibilities' => implode("\n", [
                    'Prepare and maintain project-related documents.',
                    'Organise drawings, quotations, purchase orders and reports.',
                    'Maintain document registers and revision records.',
                    'Coordinate document submissions and approvals.',
                    'Track project correspondence and supporting records.',
                    'Assist teams with reports, schedules and administrative coordination.',
                ]),

                'qualifications' => 'Strong organisational and communication skills, attention to detail, MS Office and Excel proficiency, and experience managing project documentation.',

                'is_open' => true,
            ],

        ];

        foreach ($openings as $opening) {

            Opening::updateOrCreate(
                ['slug' => $opening['slug']],
                $opening
            );

        }
    }
}
