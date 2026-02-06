<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Entity\Event;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ReservationController extends AbstractController
{
    #[Route('/reserve/{id}', name: 'event_reserve')]
    #[IsGranted('ROLE_USER')]
    public function reserve(
        Event $event,
        ReservationRepository $reservationRepository,
        EntityManagerInterface $em
    ): Response {

        $user = $this->getUser();

        // Vérifier si déjà réservé
        $existingReservation = $reservationRepository->findUserReservation($user, $event);

        if ($existingReservation) {
            $this->addFlash('warning', 'Vous avez déjà réservé cet événement.');
            return $this->redirectToRoute('event_show', ['id' => $event->getId()]);
        }

        // Créer réservation
        $reservation = new Reservation();
        $reservation->setUser($user);
        $reservation->setEvent($event);

        $em->persist($reservation);
        $em->flush();

        $this->addFlash('success', 'Réservation confirmée !');

        return $this->redirectToRoute('event_show', ['id' => $event->getId()]);
    }
    #[Route('/my-reservations', name: 'my_reservations')]
    #[IsGranted('ROLE_USER')]
    public function myReservations(ReservationRepository $reservationRepository): Response
    {
    return $this->render('reservation/my_reservations.html.twig', [
        'reservations' => $reservationRepository->findBy([
            'user' => $this->getUser()
        ])
    ]);
    }
}
