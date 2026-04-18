<?php 

namespace App\Http\Handlers;

use App\Interfaces\ApprovalInterface;

class ApprovalHandler
{
    public function __construct(
        protected ApprovalInterface $approvalRepo
    ){}

    public function handleApprovalDaftar(array $filters)
    {
       $user = auth()->user();

    if ($user->hasRole('perusahaan')) {
        return $this->approvalRepo->getApprovalDaftar($filters, [
            'type' => 'perusahaan',
            'perusahaan_id' => $user->perusahaan->id
        ]);
    }

    if ($user->hasRole('cabang')) {
        return $this->approvalRepo->getApprovalDaftar($filters, [
            'type' => 'cabang',
            'cabang_id' => $user->cabang->id
        ]);
    }

    throw new \Exception('Role tidak diizinkan');
    }
}