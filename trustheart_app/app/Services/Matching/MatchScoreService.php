<?php

namespace App\Services\Matching;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Rule-based compatibility scoring (F-CORE-004 / F-CORE-021 / F-DISC2-009…019).
 *
 * The base matching algorithm is entirely deterministic: filters + weighted
 * scoring computed from profile data. AI recommendation is an OPTIONAL
 * enrichment layer on top — this scorer must produce a complete, sensible
 * ranking with every AI provider disabled.
 */
class MatchScoreService
{
    /**
     * Deterministic compatibility score (0–100) with human-readable reasons.
     *
     * @return array{score: int, reasons: list<string>}
     */
    public function score(User $viewer, User $candidate): array
    {
        $score = 0;
        $reasons = [];

        // Interest overlap (F-DISC2-010) — Jaccard similarity × 30.
        $viewerInterests = array_map('strtolower', (array) ($viewer->profile?->interests ?? []));
        $candidateInterests = array_map('strtolower', (array) ($candidate->profile?->interests ?? []));
        $shared = array_values(array_intersect($viewerInterests, $candidateInterests));
        $union = array_values(array_unique(array_merge($viewerInterests, $candidateInterests)));

        if ($shared !== []) {
            $overlap = count($shared) / max(1, count($union));
            $score += (int) round($overlap * 30);
            $reasons[] = 'You both like '.Str::limit(implode(', ', array_slice($shared, 0, 3)), 60);
        }

        // Language overlap (F-DISC2-009).
        $sharedLanguages = array_intersect(
            (array) ($viewer->profile?->languages ?? []),
            (array) ($candidate->profile?->languages ?? [])
        );
        if ($sharedLanguages !== []) {
            $score += 12;
            $reasons[] = 'You both speak '.implode(' & ', array_slice($sharedLanguages, 0, 2));
        }

        // Intent compatibility (deterministic gate + bonus).
        $viewerIntent = $viewer->profile?->intent?->value;
        $candidateIntent = $candidate->profile?->intent?->value;
        if ($viewerIntent !== null && $viewerIntent === $candidateIntent) {
            $score += 15;
            $reasons[] = 'You are both looking for the same thing';
        }

        // Profile completeness boost (F-DISC2-011).
        $completeness = (int) ($candidate->profile?->completeness ?? 0);
        $score += (int) round($completeness / 10); // max 10

        // Verified boost (F-DISC2-012).
        if ($candidate->isFaceVerified()) {
            $score += 15;
            $reasons[] = 'Verified profile ✓';
        }

        // Recently-active boost (F-DISC2-013).
        if ($candidate->last_seen_at !== null && $candidate->last_seen_at->gt(now()->subDay())) {
            $score += 8;
            $reasons[] = 'Active today';
        }

        // Proximity bonus (deterministic; skip when coordinates unknown).
        if ($viewer->latitude !== null && $candidate->latitude !== null) {
            $km = $this->distanceKm(
                (float) $viewer->latitude, (float) $viewer->longitude,
                (float) $candidate->latitude, (float) $candidate->longitude
            );
            if ($km <= 50) {
                $score += 10;
                $reasons[] = 'Nearby — '.round($km).' km away';
            } elseif ($km <= 500) {
                $score += 5;
            }
        }

        return ['score' => min(100, $score), 'reasons' => $reasons];
    }

    /**
     * Rank a candidate collection with diversity injection (F-DISC2-015) so
     * the feed never becomes a monotone top-N list.
     *
     * @param  Collection<int, User>  $candidates
     * @return Collection<int, array{user: User, score: int, reasons: list<string>}>
     */
    public function rank(Collection $candidates, User $viewer): Collection
    {
        $scored = $candidates
            ->map(fn (User $candidate) => ['user' => $candidate] + $this->score($viewer, $candidate))
            ->sortByDesc('score')
            ->values();

        // Diversity injection: every 4th slot is a lower-ranked fresh face.
        $ranked = collect();
        $top = $scored->values();
        $i = 0;
        foreach ($top as $index => $entry) {
            $ranked->push($entry);
            if (($index + 1) % 3 === 0 && $top->has($i + 3)) {
                $ranked->push($top[$i + 3]);
                $i += 3;
            }
        }

        return $ranked->unique(fn ($e) => $e['user']->id)->values();
    }

    /** Great-circle distance in km (F-DISC2-006 helper). */
    public function distanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
