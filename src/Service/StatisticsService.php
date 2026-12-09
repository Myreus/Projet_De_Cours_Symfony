<?php

namespace App\Service;

use App\DTO\DashboardStatsDTO;
use App\Repository\BookRepository;
use App\Repository\CategoryRepository;
use App\Repository\UserRepository;

class StatisticsService
{
    public function __construct(
        private readonly BookRepository $bookRepository,
        private readonly CategoryRepository $categoryRepository,
        private readonly UserRepository $userRepository,
    ) {}

    public function getDashboardStats(): DashboardStatsDTO
    {
        $totalBooks = $this->bookRepository->countBooks();
        $reservedBooks = $this->bookRepository->countReservedBooks();
        $unreservedBooks = $totalBooks - $reservedBooks;
        $reservationRate = $totalBooks === 0 ? 0.0 : ($reservedBooks / $totalBooks) * 100.0;
        $booksByCategory = [];

        foreach ($rows as $row) {
            $booksByCategory[] = [
                'category' => (string) $row['category'],
                'total' => (int) $row['total'],
            ];
        }
        // TODO : calculer le taux, y compris si $totalBooks vaut 0.
        // TODO : récupérer les autres indicateurs et normaliser les tableaux.
        // TODO : construire et retourner le DTO (arguments nommés conseillés).
    }
}