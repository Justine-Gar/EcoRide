<?php

namespace App\Tests\Repository;

use App\Entity\Carpool;
use App\Entity\User;
use App\Entity\Car;
use App\Entity\Role;
use App\Repository\CarpoolRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Doctrine\Common\Collections\ArrayCollection;

class CarpoolRepositoryTest extends KernelTestCase
{
  private EntityManagerInterface $entityManager;
  private CarpoolRepository $carpoolRepository;

  protected function SetUp(): void
  {
    $kernel = self::bootKernel();
    $this->entityManager = $kernel->getContainer()
      ->get('doctrine')
      ->getManager();

    $this->carpoolRepository = $this->entityManager
      ->getRepository(Carpool::class);

    //Nettyer la bdd de test
    $this->cleanDatabase();
  }

  protected function tearDown(): void
  {
    $this->cleanDatabase();
    parent::tearDown();
  }

  private function cleanDatabase(): void
  {
    // Supprimer les covoiturages
    $this->entityManager->createQuery('DELETE FROM App\Entity\Carpool')->execute();
    // Supprimer les voitures
    $this->entityManager->createQuery('DELETE FROM App\Entity\Car')->execute();
    // Supprimer les utilisateurs
    $this->entityManager->createQuery('DELETE FROM App\Entity\User')->execute();
    // Supprimer les rôles
    $this->entityManager->createQuery('DELETE FROM App\Entity\Role')->execute();

    $this->entityManager->flush();
  }

  /**
   * Test de création d'un covoiturage
   */
  public function testCreateCarpool(): void
  {
    // Arrange
    $user = $this->createTestUser('Conducteur');
    $car = $this->createTestCar($user);

    $carpoolData = [
      'date_start' => '2024-12-25',
      'hour_start' => '10:00:00',
      'location_start' => 'Paris',
      'date_reach' => '2024-12-25',
      'hour_reach' => '12:00:00',
      'location_reach' => 'Lyon',
      'nbr_places' => 3,
      'credits' => 25,
      'lat_start' => '48.8566',
      'lng_start' => '2.3522',
      'lat_reach' => '45.7640',
      'lng_reach' => '4.8357',
      'car_id' => $car->getId()
    ];

    // Act
    $carpool = $this->carpoolRepository->createCarpool($user, $carpoolData);

    // Assert
    $this->assertInstanceOf(Carpool::class, $carpool);
    $this->assertEquals('Paris', $carpool->getLocationStart());
    $this->assertEquals('Lyon', $carpool->getLocationReach());
    $this->assertEquals(3, $carpool->getNbrPlaces());
    $this->assertEquals(25, $carpool->getCredits());
    $this->assertEquals(Carpool::STATUS_WAITING, $carpool->getStatut());
    $this->assertEquals($user, $carpool->getUser());

    // Vérifier que le covoiturage est persisté
    $savedCarpool = $this->carpoolRepository->find($carpool->getIdCarpool());
    $this->assertNotNull($savedCarpool);
    $this->assertEquals($carpool->getIdCarpool(), $savedCarpool->getIdCarpool());
  }

  /**
   * Méthodes utilitaires pour créer des entités de test
   */
  private function createTestUser(string $roleName, string $email = 'test@example.com'): User
  {
    // Créer le rôle
    $role = new Role();
    $role->setNameRole($roleName);
    $this->entityManager->persist($role);

    // Créer l'utilisateur
    $user = new User();
    $user->setFirstname('Test')
      ->setName('User')
      ->setEmail($email)
      ->setPassword('$2y$13$test.hash.password')
      ->setCredits(100);

    $user->addRole($role);

    $this->entityManager->persist($user);
    $this->entityManager->flush();

    return $user;
  }

  private function createTestCar(User $user): Car
  {
    $car = new Car();
    $car->setMarque('Peugeot')
      ->setModele('308')
      ->setColor('Bleu')
      ->setEnergie('essence')
      ->setNbrPlaces(5)
      ->setLicensePlate('AB-123-CD')
      ->setFirstRegistration(new \DateTime('2020-01-01'))
      ->setUser($user);

    $this->entityManager->persist($car);
    $this->entityManager->flush();

    return $car;
  }

}