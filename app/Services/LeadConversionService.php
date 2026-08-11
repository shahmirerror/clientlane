<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\Lead;
use Illuminate\Support\Facades\DB;
use LogicException;

class LeadConversionService
{
    public function convert(Lead $lead, ?string $companyName = null, ?array $deal = null): Contact
    {
        if ($lead->converted_at) {
            throw new LogicException('This lead has already been converted.');
        }

        return DB::transaction(function () use ($lead, $companyName, $deal): Contact {
            $company = filled($companyName)
                ? Company::query()->firstOrCreate(['name' => trim($companyName)])
                : null;
            [$firstName, $lastName] = $this->splitName($lead->name);

            $contact = Contact::query()->firstOrCreate(
                ['email' => $lead->email],
                [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'phone' => $lead->phone,
                    'company_id' => $company?->id,
                ],
            );

            if ($company && ! $contact->company_id) {
                $contact->update(['company_id' => $company->id]);
            }

            $createdDeal = null;

            if ($deal) {
                $createdDeal = Deal::query()->create([
                    'contact_id' => $contact->id,
                    'company_id' => $company?->id,
                    'title' => $deal['title'],
                    'amount' => $deal['amount'] ?? 0,
                    'stage' => $deal['stage'] ?? 'prospecting',
                ]);
            }

            $lead->update([
                'status' => 'converted',
                'converted_at' => now(),
                'contact_id' => $contact->id,
                'company_id' => $company?->id,
                'deal_id' => $createdDeal?->id,
            ]);

            return $contact;
        });
    }

    /** @return array{string, string} */
    private function splitName(string $name): array
    {
        $parts = preg_split('/\s+/', trim($name), 2) ?: [];

        return [$parts[0] ?? 'Lead', $parts[1] ?? 'Contact'];
    }
}
