<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\ContactForm;
use App\Models\Invoice;
use App\Models\TeamMember;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SoftDeleteCascade
{
    /**
     * Soft delete a user and cascade to team members, bookings, transactions; null enquiry links.
     */
    public function softDeleteUserAndDependents(User $user): void
    {
        TeamMember::where('company_user_id', $user->id)->delete();
        Booking::where('user_id', $user->id)->delete();
        $transactionIds = Transaction::where('user_id', $user->id)->pluck('id');
        if ($transactionIds->isNotEmpty()) {
            Invoice::whereIn('transaction_id', $transactionIds)->delete();
        }
        Transaction::where('user_id', $user->id)->delete();
        ContactForm::where('user_id', $user->id)->update(['user_id' => null]);
        $user->delete();
    }

        /**
     * Restore a soft-deleted user together with the records that were deleted with them
     * (team members, bookings, transactions, invoices). Anything deleted earlier stays deleted.
     */
    public function restoreUserAndDependents(User $user): void
    {
        DB::transaction(function () use ($user) {
            $deletedAt = $user->deleted_at;
            $from = $deletedAt->copy()->subMinutes(2);
            $to = $deletedAt->copy()->addSeconds(5);

            $user->restore();

            TeamMember::onlyTrashed()
                ->where('company_user_id', $user->id)
                ->whereBetween('deleted_at', [$from, $to])
                ->restore();

            Booking::onlyTrashed()
                ->where('user_id', $user->id)
                ->whereBetween('deleted_at', [$from, $to])
                ->restore();

            $transactionIds = Transaction::onlyTrashed()
                ->where('user_id', $user->id)
                ->whereBetween('deleted_at', [$from, $to])
                ->pluck('id');

            if ($transactionIds->isNotEmpty()) {
                Transaction::onlyTrashed()->whereIn('id', $transactionIds)->restore();
                Invoice::onlyTrashed()
                    ->whereIn('transaction_id', $transactionIds)
                    ->whereBetween('deleted_at', [$from, $to])
                    ->restore();
            }
        });
    }
    
    /**
     * Soft delete an enquiry independently.
     * Does not soft-delete the associated user if linked — enquiries and members are separate.
     */
    public function softDeleteEnquiry(ContactForm $enquiry): void
    {
        $enquiry->delete();
    }

    /**
     * Bulk soft delete enquiries with cascade.
     *
     * @param  list<int>  $ids
     */
    public function softDeleteEnquiries(array $ids): int
    {
        $enquiries = ContactForm::whereIn('id', $ids)->get();
        $deletedCount = 0;

        foreach ($enquiries as $enquiry) {
            $this->softDeleteEnquiry($enquiry);
            $deletedCount++;
        }

        return $deletedCount;
    }

    /**
     * Soft-delete a team member and their bookings.
     * Does not soft-delete the company, transactions, or enquiries.
     */
    public function removeTeamMember(TeamMember $member): void
    {
        DB::transaction(function () use ($member) {
            $company = $member->company;

            if (! $company || $company->trashed()) {
                throw ValidationException::withMessages([
                    'team_member' => ['Selected team member is invalid for this business account.'],
                ]);
            }

            if (($company->account_type ?? 'individual') !== 'business') {
                throw ValidationException::withMessages([
                    'account_type' => ['Team members can only be removed from business accounts.'],
                ]);
            }

            if ($member->trashed()) {
                throw ValidationException::withMessages([
                    'team_member' => ['Selected team member is invalid for this business account.'],
                ]);
            }

            Booking::where('team_member_id', $member->id)->delete();
            $member->delete();
        });
    }
}
