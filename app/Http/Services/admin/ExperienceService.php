<?php

namespace App\Http\Services\Admin;

use App\Models\Experience;
use Illuminate\Support\Facades\DB;

class ExperienceService
{
    public function getAllExperiences()
    {
        return Experience::orderBy('urutan', 'asc')->orderBy('id', 'desc')->get();
    }

    public function storeExperience(array $data)
    {
        return DB::transaction(function () use ($data) {
            Experience::query()->increment('urutan');
            $data['urutan'] = 1;
            $experience = Experience::create($data);
            $this->normalizeOrder();

            return $experience;
        });
    }

    public function updateExperience(Experience $experience, array $data)
    {
        unset($data['urutan']);
        return $experience->update($data);
    }

    public function moveExperience(Experience $experience, string $direction): bool
    {
        return DB::transaction(function () use ($experience, $direction) {
            $items = $this->getAllExperiences()->values();
            $currentIndex = $items->search(fn ($item) => $item->id === $experience->id);

            if ($currentIndex === false) {
                return false;
            }

            $targetIndex = $direction === 'up' ? $currentIndex - 1 : $currentIndex + 1;

            if ($targetIndex < 0 || $targetIndex >= $items->count()) {
                return false;
            }

            // Reorder array by swapping adjacent items
            $ordered = $items->all();
            [$ordered[$currentIndex], $ordered[$targetIndex]] = [$ordered[$targetIndex], $ordered[$currentIndex]];

            foreach ($ordered as $idx => $item) {
                $item->update(['urutan' => $idx + 1]);
            }

            return true;
        });
    }

    public function deleteExperience(Experience $experience)
    {
        return DB::transaction(function () use ($experience) {
            $deleted = $experience->delete();
            $this->normalizeOrder();
            return $deleted;
        });
    }

    private function normalizeOrder(): void
    {
        $items = $this->getAllExperiences();
        foreach ($items as $idx => $item) {
            if ((int) $item->urutan !== $idx + 1) {
                $item->update(['urutan' => $idx + 1]);
            }
        }
    }
}
