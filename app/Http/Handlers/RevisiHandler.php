<?php

namespace App\Http\Handlers;

use App\Models\Mentor;
use App\Models\Peserta;
use Illuminate\Support\Facades\DB;
use App\Interfaces\RevisiInterface;
use App\Interfaces\PesertaInterface;
use Illuminate\Support\Facades\Auth;

class RevisiHandler
{
    private RevisiInterface $revisiRepo;
    private PesertaInterface $pesertaRepo;

    public function __construct(
        RevisiInterface $revisiRepo,
        PesertaInterface $pesertaRepo
    ) {
        $this->revisiRepo = $revisiRepo;
        $this->pesertaRepo = $pesertaRepo;
    }

    public function createRevisi(string $pesertaId, string $tahapRevisi, array $revisiTexts, ?int $idRoute = null): array
    {
        DB::beginTransaction();
        try {
            $peserta = $this->pesertaRepo->find($pesertaId);
            if (!$peserta) {
                throw new \Exception("Peserta tidak ditemukan", 404);
            }

            $createdItems = [];

            foreach ($revisiTexts as $index => $text) {
                $revisi = $this->revisiRepo->create([
                    'id_peserta' => $pesertaId,
                    'id_route' => $idRoute,
                    'tahap_revisi' => $tahapRevisi,
                    'no_urut' => $index + 1,
                    'revisi_text' => $text,
                    'is_checked' => false,
                ]);

                $createdItems[] = $revisi;
            }

            DB::commit();
            return $createdItems;

        } catch (\Throwable $th) {
            DB::rollBack();
            throw new \Exception('Gagal membuat revisi: ' . $th->getMessage());
        }
    }

    public function updateChecklist(array $revisiIds, bool $isChecked, string $pesertaId)
    {
        $revisiItems = $this->revisiRepo->findByIdsAndPeserta($revisiIds, $pesertaId);

        if ($revisiItems->isEmpty()) {
            throw new \Exception('Item revisi tidak ditemukan', 404);
        }

        $mentorId = Auth::id();
        
        if (!$mentorId) {
            throw new \Exception('mentor tidak ditemukan', 401);
        }

        return $this->revisiRepo->updateChecklist(
            $revisiItems,
            $isChecked,
            $mentorId,
            now()
        );
    }

    public function getTrackRecord(string $pesertaId): array
    {
        $peserta = $this->pesertaRepo->findWithRelations($pesertaId, [
            'progress.project',
            'progress.jurnal',
            'presentasi'
        ]);

        if (!$peserta) {
            throw new \Exception("Peserta tidak ditemukan", 404);
        }

        $revisi = $this->revisiRepo->findByPeserta($pesertaId)
            ->groupBy('tahap_revisi');

        return [
            'peserta' => $peserta,
            'progress' => $peserta->progress ?? null,
            'revisi' => $revisi,
            'presentasi' => $peserta->presentasi ?? null,
        ];
    }

    public function parseRevisiText(string $revisiText): array
    {
        $lines = explode("\n", $revisiText);
        
        $items = [];
        foreach ($lines as $line) {
            $line = trim($line);
            
            if (empty($line)) {
                continue;
            }
            
            $cleaned = preg_replace('/^\d+[\.\)]\s*/', '', $line);
            $cleaned = preg_replace('/^[-\*]\s*/', '', $cleaned);
            
            if (!empty($cleaned)) {
                $items[] = $cleaned;
            }
        }
        
        return $items;
    }
}