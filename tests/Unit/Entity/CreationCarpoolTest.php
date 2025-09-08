<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Carpool;
use App\Entity\User;
use PHPUnit\Framework\TestCase;

/**
 * Test Simple : Création d'un covoiturage
 * 
 * je teste qu'on peut créer un covoiturage avec toute les infos
 */
class CreationCarpoolTest extends TestCase
{
  /**
   * 1 Je vérifie si c'est bien un covoiturage vide
   */
  public function testCreatedCarpool(): void
  {
    $covoiturage = new Carpool();

    $this->assertInstanceOf(Carpool::class, $covoiturage);

    $this->assertNull($covoiturage->getIdCarpool());

    $this->assertCount(0,$covoiturage->getPassengers());
  }
  /**
   * 2. je définie les lieux départ/arrivée
   */
  public function testDestination(): void
  {
    $covoiturage = new Carpool();

    $covoiturage->setLocationStart('Paris');
    $covoiturage->setLocationReach('Blois');

    $this->assertEquals('Paris', $covoiturage->getLocationStart());
    $this->assertEquals('Blois', $covoiturage->getLocationReach());
  }
  /**
   * 3. je définis le nombre de place et les crédits
   */
  public function testNbrPlacesCredtis(): void
  {
    $covoiturage = new Carpool();

    $covoiturage->setNbrPlaces(3);
    $covoiturage->setCredits(25);

    $this->assertEquals(3, $covoiturage->getNbrPlaces());
    $this->assertEquals(25, $covoiturage->getCredits());
  }
  /**
   * 4. je définis les dates et heures
   */
  public function testDefinedDateHours(): void
  {
    $covoiturage = new Carpool();

    $dateStart = new \DateTime('2025-07-25');
    $hoursStart = new \DateTime('09:00');
    $dateReach = new \DateTime('2025-07-25');
    $hoursReach = new \DateTime('12:00');

    $covoiturage->setDateStart($dateStart);
    $covoiturage->setHourStart($hoursStart);
    $covoiturage->setDateReach($dateReach);
    $covoiturage->setHourReach($hoursReach);

    $this->assertEquals($dateStart, $covoiturage->getDateStart());
    $this->assertEquals($hoursStart, $covoiturage->getHourStart());
    $this->assertEquals($dateReach, $covoiturage->getDateReach());
    $this->assertEquals($hoursReach, $covoiturage->getHourReach());
  }
  /**
   * 5. je définis le statut du covoiturage
   */
  public function testDefinedStatus(): void
  {
    $covoiturage = new Carpool();

    $covoiturage->setStatut(Carpool::STATUS_WAITING);

    $this->assertEquals(Carpool::STATUS_WAITING, $covoiturage->getStatut());

    $this->assertTrue($covoiturage->isWaitingCarpool());

    $this->assertFalse($covoiturage->isActiveCarpool());
  }
  /**
   * 6. j'attribue un conducteur au covoiturage
   */
  public function testAttributConducteur(): void
  {
    $covoiturage = new Carpool();
    $conducteur = new User();

    $conducteur->setName('Dupont');
    $conducteur->setFirstname('Jean');
    $conducteur->setEmail('jean.dupont@example.com');

    $covoiturage->setUser($conducteur);

    $this->assertEquals($conducteur, $covoiturage->getUser());

    $this->assertEquals('Dupont', $covoiturage->getUser()->getName());
  }
  /**
   * 7. je créer un covoiturage COMPLET
   */
  public function testCarpoolCompleted(): void
  {
    $covoiturage = new Carpool();

    $conducteur = new User();
    $conducteur->setName('Martin');
    $conducteur->setFirstname('Marie');
    $conducteur->setEmail('marie.martin@example.com');

    $covoiturage->setUser($conducteur);
    $covoiturage->setLocationStart('Paris');
    $covoiturage->setLocationReach('Lyon');
    $covoiturage->setDateStart(new \DateTime('2024-12-25'));
    $covoiturage->setHourStart(new \DateTime('09:00'));
    $covoiturage->setDateReach(new \DateTime('2024-12-25'));
    $covoiturage->setHourReach(new \DateTime('12:00'));
    $covoiturage->setNbrPlaces(3);
    $covoiturage->setCredits(25);
    $covoiturage->setStatut(Carpool::STATUS_WAITING);

    $this->assertEquals($conducteur, $covoiturage->getUser());
    $this->assertEquals('Paris', $covoiturage->getLocationStart());
    $this->assertEquals('Lyon', $covoiturage->getLocationReach());
    $this->assertEquals(3, $covoiturage->getNbrPlaces());
    $this->assertEquals(25, $covoiturage->getCredits());
    $this->assertTrue($covoiturage->isWaitingCarpool());

    $this->assertEquals(3, $covoiturage->getAvailablePlace()); // 3 places libres
    $this->assertFalse($covoiturage->isFull()); // Pas encore plein
    $this->assertEquals(1, $covoiturage->getTotalPeopleVehicule()); // Juste le conducteur
  }
  /**
   * 8. je teste un covoiturage qui peut calculer le nombre de place disponibles
   */
  public function testCalculPlaceRestante(): void
  {
    $covoiturage = new Carpool();
    $covoiturage->setNbrPlaces(4);

    $this->assertEquals(4, $covoiturage->getAvailablePlace());
    $this->assertFalse($covoiturage->isFull());
    $this->assertTrue($covoiturage->canAccomodate(2)); // Peut accueillir 2 personnes

    $passager = new User();
    $covoiturage->addPassenger($passager);

    $this->assertEquals(3, $covoiturage->getAvailablePlace());
    $this->assertFalse($covoiturage->isFull());
    $this->assertTrue($covoiturage->canAccomodate(3));
    $this->assertFalse($covoiturage->canAccomodate(4)); // Trop !
  }
}