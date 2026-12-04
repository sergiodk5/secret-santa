<?php

namespace App\Actions\Groups;

use Random\Randomizer;

class PickMatches
{
    private const int MAX_STEPS = 200_000;

    private int $steps = 0;

    public function __construct(private Randomizer $randomizer = new Randomizer) {}

    /**
     * Pick who gives to whom so that nobody gives to themselves or to someone they are excluded from.
     * Mutual pairs (A gives to B and B gives to A) are avoided whenever another solution exists.
     *
     * @param  list<int>  $people
     * @param  list<array{int, int}>  $exclusions
     * @return array<int, int>|null giver => receiver, or null when no draw is possible
     */
    public function handle(array $people, array $exclusions): ?array
    {
        if (count($people) < 2) {
            return null;
        }

        $forbidden = [];

        foreach ($people as $person) {
            $forbidden[$person][$person] = true;
        }

        foreach ($exclusions as [$first, $second]) {
            $forbidden[$first][$second] = true;
            $forbidden[$second][$first] = true;
        }

        if (count($people) >= 3) {
            $matches = $this->search($people, $forbidden, avoidMutualPairs: true);

            if ($matches !== null) {
                return $matches;
            }
        }

        return $this->search($people, $forbidden, avoidMutualPairs: false);
    }

    /**
     * @param  list<int>  $people
     * @param  array<int, array<int, true>>  $forbidden
     * @return array<int, int>|null
     */
    private function search(array $people, array $forbidden, bool $avoidMutualPairs): ?array
    {
        $this->steps = 0;

        $candidates = [];

        foreach ($people as $giver) {
            $candidates[$giver] = array_values(array_filter(
                $people,
                fn (int $receiver) => ! isset($forbidden[$giver][$receiver]),
            ));
        }

        $givers = $this->randomizer->shuffleArray($people);
        usort($givers, fn (int $a, int $b) => count($candidates[$a]) <=> count($candidates[$b]));

        $matches = [];

        return $this->assign($givers, 0, $candidates, $matches, [], $avoidMutualPairs) ? $matches : null;
    }

    /**
     * @param  list<int>  $givers
     * @param  array<int, list<int>>  $candidates
     * @param  array<int, int>  $matches
     * @param  array<int, true>  $taken
     */
    private function assign(array $givers, int $index, array $candidates, array &$matches, array $taken, bool $avoidMutualPairs): bool
    {
        if ($index === count($givers)) {
            return true;
        }

        if (++$this->steps > self::MAX_STEPS) {
            return false;
        }

        $giver = $givers[$index];

        foreach ($this->randomizer->shuffleArray($candidates[$giver]) as $receiver) {
            if (isset($taken[$receiver])) {
                continue;
            }

            if ($avoidMutualPairs && ($matches[$receiver] ?? null) === $giver) {
                continue;
            }

            $matches[$giver] = $receiver;

            if ($this->assign($givers, $index + 1, $candidates, $matches, $taken + [$receiver => true], $avoidMutualPairs)) {
                return true;
            }

            unset($matches[$giver]);
        }

        return false;
    }
}
