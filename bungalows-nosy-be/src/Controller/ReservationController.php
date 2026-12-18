<?php
declare(strict_types=1);

namespace Bungalows\Controller;

use Bungalows\Base;
use Bungalows\ReservationService;

final class ReservationController
{
    private ReservationService $service;

    public function __construct(private array $saisie, private string $jour)
    {
        $this->service = new ReservationService(Base::ouvrir());
    }

    public function devis(): array
    {
        return [
            'saisie' => $this->saisie,
            'resultat' => $this->service->devis($this->saisie, $this->jour),
            'message' => null,
        ];
    }

    public function reserver(): array
    {
        return ['saisie' => $this->saisie] + $this->service->reserver($this->saisie, $this->jour);
    }

    public function annuler(int $id): array
    {
        return ['saisie' => $this->saisie] + $this->service->annuler($id, $this->jour);
    }
}
