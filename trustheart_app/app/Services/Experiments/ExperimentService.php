<?php

namespace App\Services\Experiments;

use App\Models\Experiment;
use App\Models\ExperimentAssignment;

/**
 * Experimentation (F-WC36): deterministic, sticky variant assignment via
 * hash(user_id + experiment key) — reproducible, no randomness drift.
 */
class ExperimentService
{
    /** Assign (sticky) and return the variant key for a user. */
    public function variant(string $experimentKey, mixed $user, array $defaultVariants = ['control', 'treatment']): string
    {
        $experiment = Experiment::query()->firstOrCreate(
            ['key' => $experimentKey],
            ['name' => $experimentKey, 'variants' => $defaultVariants, 'status' => 'running']
        );

        $existing = ExperimentAssignment::query()
            ->where('experiment_id', $experiment->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing !== null) {
            return $existing->variant;
        }

        $variants = $experiment->variants ?: $defaultVariants;
        $hash = crc32($experimentKey.'|'.$user->id);
        $variant = $variants[$hash % count($variants)];

        ExperimentAssignment::query()->create([
            'experiment_id' => $experiment->id,
            'user_id' => $user->id,
            'variant' => $variant,
        ]);

        return $variant;
    }

    /** Record a conversion for the user's assigned variant. */
    public function convert(string $experimentKey, mixed $user): void
    {
        ExperimentAssignment::query()
            ->whereHas('experiment', fn ($q) => $q->where('key', $experimentKey))
            ->where('user_id', $user->id)
            ->update(['converted' => true]);
    }

    /** Results summary: conversions per variant (honest denominators). */
    public function results(string $experimentKey): array
    {
        return ExperimentAssignment::query()
            ->whereHas('experiment', fn ($q) => $q->where('key', $experimentKey))
            ->get()
            ->groupBy('variant')
            ->map(fn ($rows) => [
                'assigned' => $rows->count(),
                'converted' => $rows->where('converted', true)->count(),
            ])
            ->all();
    }
}
