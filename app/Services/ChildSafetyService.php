<?php

namespace App\Services;

use App\Models\GuardianConsent;
use App\Models\Member;
use Illuminate\Validation\ValidationException;

class ChildSafetyService
{
    public function hasActiveConsent(Member $child, string $scope = 'messaging'): bool
    {
        return GuardianConsent::where('child_member_id', $child->id)
            ->where('scope', $scope)
            ->where('status', 'approved')
            ->whereNotNull('approved_at')
            ->where(function ($query): void {
                $query->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->exists();
    }

    public function canCommunicate(Member $subject, string $scope = 'messaging'): bool
    {
        if (! $subject->is_minor) {
            return true;
        }

        return $this->hasActiveConsent($subject, $scope);
    }

    public function assertCanCommunicate(Member $subject, string $scope = 'messaging'): void
    {
        if (! $this->canCommunicate($subject, $scope)) {
            throw ValidationException::withMessages([
                'member' => 'Active guardian consent is required before communicating with this minor.',
            ]);
        }
    }

    public function visibleFields(Member $member): array
    {
        $fields = [
            'id' => $member->id,
            'first_name' => $member->first_name,
            'last_name' => $member->last_name,
            'phone' => $member->phone,
            'email' => $member->email,
        ];

        if ($member->is_minor && ! $member->directory_visible) {
            $fields['phone'] = null;
            $fields['email'] = null;
        }

        return $fields;
    }
}
