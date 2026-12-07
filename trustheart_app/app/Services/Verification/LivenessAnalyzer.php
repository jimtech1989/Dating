<?php

namespace App\Services\Verification;

/**
 * Analyses the captured head-motion trajectory from the browser capture
 * pipeline (frame timestamps + estimated yaw/pitch per frame).
 *
 * The camera capture component streams downsampled frames while the member
 * performs the randomised challenge (turn left, right, up, down). This class
 * validates the motion actually happened in the requested directions and that
 * the trajectory is smooth (not a spliced/replayed video).
 */
class LivenessAnalyzer
{
    /**
     * @param  list<array{t: float, yaw: float, pitch: float, quality: float}>  $frames
     * @param  list<string>  $challenge  e.g. ['left','right','up','down']
     * @return array{passed: bool, score: float, completed: list<string>, reasons: list<string>}
     */
    public function analyse(array $frames, array $challenge): array
    {
        $reasons = [];
        $completed = [];

        if (count($frames) < 10) {
            return ['passed' => false, 'score' => 0.0, 'completed' => [], 'reasons' => ['Too few frames captured — keep your face in view.']];
        }

        $yaws = array_column($frames, 'yaw');
        $pitches = array_column($frames, 'pitch');

        $yawRange = max($yaws) - min($yaws);
        $pitchRange = max($pitches) - min($pitches);

        foreach ($challenge as $direction) {
            $ok = match ($direction) {
                'left' => min($yaws) <= -18,
                'right' => max($yaws) >= 18,
                'up' => max($pitches) >= 14,
                'down' => min($pitches) <= -14,
                default => false,
            };

            if ($ok) {
                $completed[] = $direction;
            } else {
                $reasons[] = "Head turn '{$direction}' was not detected — try again in better lighting.";
            }
        }

        $trajectorySmooth = $this->isSmooth($frames);
        if (! $trajectorySmooth) {
            $reasons[] = 'Motion trajectory looked unnatural (possible replay).';
        }

        $motionScore = min(1.0, ($yawRange / 50 + $pitchRange / 40) / 2);
        $completionScore = count($completed) / max(1, count($challenge));
        $score = round($motionScore * 0.4 + $completionScore * 0.6, 4);

        return [
            'passed' => count($completed) === count($challenge) && $trajectorySmooth,
            'score' => $score,
            'completed' => $completed,
            'reasons' => $reasons,
        ];
    }

    /**
     * A genuine head turn accelerates and decelerates; a static photo or a
     * screen replay produces flat or jittery series. Check frame deltas.
     *
     * @param  list<array{t: float, yaw: float, pitch: float, quality: float}>  $frames
     */
    protected function isSmooth(array $frames): bool
    {
        $deltas = [];
        for ($i = 1; $i < count($frames); $i++) {
            $dt = max(0.016, $frames[$i]['t'] - $frames[$i - 1]['t']);
            $deltas[] = abs($frames[$i]['yaw'] - $frames[$i - 1]['yaw']) / $dt;
        }

        if ($deltas === []) {
            return false;
        }

        $mean = array_sum($deltas) / count($deltas);
        $variance = array_sum(array_map(fn ($d) => ($d - $mean) ** 2, $deltas)) / count($deltas);

        // Some variance is natural; zero variance means a frozen image.
        return $variance > 0.5 && $mean < 400;
    }
}
