<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RatioController extends Controller
{
    public function index(): View
    {
        return view('home');
    }

    public function ratio(Request $request): View
    {
        $values = $request->validate([
            'numerator' => ['required', 'integer', 'min:0', 'max:9007199254740991'],
            'denominator' => ['required', 'integer', 'min:0', 'max:9007199254740991'],
            'algorithm' => ['required', 'in:iterative,recursive'],
        ]);

        $a = (int) $values['numerator'];
        $b = (int) $values['denominator'];
        $gcd = $this->calculateGcd($a, $b, $values['algorithm']);

        return view('home', [
            'activeTab' => 'manual',
            'algorithm' => $values['algorithm'],
            'manual' => [
                'a' => $a,
                'b' => $b,
                'gcd' => $gcd,
                'ratio' => $a === 0 && $b === 0 ? '0 : 0 (tak terdefinisi)' : intdiv($a, $gcd).' : '.intdiv($b, $gcd),
            ],
        ]);
    }

    public function compare(Request $request): View
    {
        $values = $request->validate([
            'algorithm' => ['required', 'in:iterative,recursive'],
            'players' => ['required', 'array', 'size:2'],
            'players.*.name' => ['required', 'string', 'max:160'],
            'players.*.numerator' => ['required', 'integer', 'min:0', 'max:9007199254740991'],
            'players.*.denominator' => ['required', 'integer', 'min:0', 'max:9007199254740991'],
            'numerator_label' => ['required', 'string', 'max:100'],
            'denominator_label' => ['required', 'string', 'max:100'],
        ]);

        $players = array_map(function (array $player) use ($values): array {
            $a = (int) $player['numerator'];
            $b = (int) $player['denominator'];
            $gcd = $this->calculateGcd($a, $b, $values['algorithm']);

            return [
                'name' => $player['name'],
                'a' => $a,
                'b' => $b,
                'gcd' => $gcd,
                'ratio' => $a === 0 && $b === 0 ? '0 : 0 (tak terdefinisi)' : intdiv($a, $gcd).' : '.intdiv($b, $gcd),
            ];
        }, $values['players']);

        return view('home', [
            'activeTab' => 'csv',
            'algorithm' => $values['algorithm'],
            'players' => $players,
            'numeratorLabel' => $values['numerator_label'],
            'denominatorLabel' => $values['denominator_label'],
        ]);
    }

    public function benchmark(Request $request): JsonResponse
    {
        $values = $request->validate([
            'max_n' => ['required', 'integer', 'min:8', 'max:40'],
        ]);
        $maxN = (int) $values['max_n'];
        $step = max(1, (int) floor(($maxN - 8) / 8));
        $results = [];

        for ($n = 8; $n <= $maxN; $n += $step) {
            [$a, $b] = $this->fibonacciPair($n);
            $repetitions = 1000;
            $iterativeTime = $recursiveTime = 0.0;

            do {
                $iterativeTime = $this->timeGcd($a, $b, 'iterative', $repetitions);
                $recursiveTime = $this->timeGcd($a, $b, 'recursive', $repetitions);
                $repetitions = min(100000, $repetitions * 5);
            } while (max($iterativeTime, $recursiveTime) < 1.0 && $repetitions < 100000);

            $results[] = [
                'n' => $n,
                'a' => $a,
                'b' => $b,
                'iterative_ms' => $iterativeTime,
                'recursive_ms' => $recursiveTime,
            ];
        }

        return response()->json(['results' => $results]);
    }

    private function calculateGcd(int $a, int $b, string $algorithm): int
    {
        return $algorithm === 'recursive'
            ? $this->gcdRecursive($a, $b)
            : $this->gcdIterative($a, $b);
    }

    private function gcdIterative(int $a, int $b): int
    {
        while ($b !== 0) {
            [$a, $b] = [$b, $a % $b];
        }

        return $a;
    }

    private function gcdRecursive(int $a, int $b): int
    {
        return $b === 0 ? $a : $this->gcdRecursive($b, $a % $b);
    }

    private function fibonacciPair(int $n): array
    {
        $a = 1;
        $b = 1;
        for ($i = 2; $i < $n; $i++) {
            [$a, $b] = [$b, $a + $b];
        }

        return [$b, $a];
    }

    private function timeGcd(int $a, int $b, string $algorithm, int $repetitions): float
    {
        $start = hrtime(true);
        $sink = 0;
        for ($i = 0; $i < $repetitions; $i++) {
            $sink += $this->calculateGcd($a, $b, $algorithm);
        }
        $elapsedNs = hrtime(true) - $start;

        return ($elapsedNs / 1_000_000) / $repetitions;
    }
}
