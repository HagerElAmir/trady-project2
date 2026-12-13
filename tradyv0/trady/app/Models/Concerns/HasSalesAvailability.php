<?php

namespace App\Models\Concerns;

trait HasSalesAvailability
{
    /**
     * Describe this supplier's persisted order availability for buyer surfaces.
     * The supplier record controls sales availability; an inactive owner account
     * is reported separately as an administrative restriction.
     */
    public function salesAvailability(): array
    {
        $ownerIsActive = $this->relationLoaded('user')
            ? $this->getRelation('user')?->is_active
            : $this->user()->value('is_active');

        if ($ownerIsActive !== null && !(bool) $ownerIsActive) {
            return [
                'state' => 'admin_restricted',
                'can_order' => false,
                'label' => 'Admin Restricted',
                'message' => 'Ordering is unavailable due to an administrative restriction.',
            ];
        }

        if (!$this->is_active) {
            return [
                'state' => 'sales_suspended',
                'can_order' => false,
                'label' => 'Sales Suspended',
                'message' => 'This supplier is not accepting orders currently.',
            ];
        }

        return [
            'state' => 'open',
            'can_order' => true,
            'label' => 'Open for Orders',
            'message' => 'This supplier is currently accepting orders.',
        ];
    }
}
