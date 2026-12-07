<?php

namespace App\Services\Compatibility;

use App\Models\CompatibilityAnswer;

/**
 * Compatibility scoring (F-WC7): fully deterministic, explainable and
 * privacy-safe — no AI in the scoring path (F-CORE AI-support-only).
 */
class CompatibilityService
{
    /** @var array<string, float> dimension weights (admin-tunable via settings) */
    public const WEIGHTS = [
        'values' => 0.30,
        'attachment' => 0.20,
        'love_language' => 0.15,
        'communication' => 0.15,
        'lifestyle' => 0.10,
        'family' => 0.10,
    ];

    /** Store/update an answer (F-WC7-001…010). */
    public function answer(mixed $user, string $dimension, int $questionNo, int $value): CompatibilityAnswer
    {
        return CompatibilityAnswer::query()->updateOrCreate(
            ['user_id' => $user->id, 'dimension' => $dimension, 'question_no' => $questionNo],
            ['answer' => $value]
        );
    }

    /**
     * Pair score 0–100: weighted per-dimension similarity, deterministic.
     * Explanation lists the contributing dimensions (F-WC7-015…017).
     */
    public function score(mixed $a, mixed $b): array
    {
        $byDimA = $this->dimensionAverages($a);
        $byDimB = $this->dimensionAverages($b);

        $total = 0.0;
        $weightSum = 0.0;
        $breakdown = [];

        foreach (self::WEIGHTS as $dimension => $weight) {
            if (! isset($byDimA[$dimension], $byDimB[$dimension])) {
                continue; // incomplete answers → excluded, disclosed via confidence
            }

            $similarity = 1 - min(1, abs($byDimA[$dimension] - $byDimB[$dimension]) / 100);
            $total += $similarity * $weight;
            $weightSum += $weight;
            $breakdown[$dimension] = round($similarity * 100);
        }

        $score = $weightSum > 0 ? (int) round(100 * $total / $weightSum) : 0;

        return [
            'score' => $score,
            'breakdown' => $breakdown,
            'confidence' => $weightSum >= 0.99 ? 'high' : ($weightSum > 0 ? 'partial' : 'none'),
        ];
    }

    /** @return array<string, float> */
    protected function dimensionAverages(mixed $user): array
    {
        return CompatibilityAnswer::query()
            ->where('user_id', $user->id)
            ->get()
            ->groupBy('dimension')
            ->map(fn ($rows) => (float) $rows->avg('answer'))
            ->all();
    }
}
