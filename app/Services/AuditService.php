<?php

namespace App\Services;

use App\Models\ActivityLogModel;

class AuditService
{
    public function log(
        string $action,
        string $entity,
        ?int $entityId = null,
        ?array $oldValue = null,
        ?array $newValue = null
    ): void {
        $request = service('request');

        (new ActivityLogModel())->insert([
            'user_id'    => auth()->id(),
            'action'     => $action,
            'entity'     => $entity,
            'entity_id'  => $entityId,
            'old_value'  => $oldValue !== null ? json_encode($oldValue) : null,
            'new_value'  => $newValue !== null ? json_encode($newValue) : null,
            'ip'         => method_exists($request, 'getIPAddress') ? $request->getIPAddress() : null,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
