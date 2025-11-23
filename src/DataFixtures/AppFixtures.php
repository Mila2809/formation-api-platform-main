<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {

        $admin = new User();
        $admin->setEmail('admin@example.com');
        $admin->setFirstname('Admin');
        $admin->setLastname('User');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        $user = new User();
        $user->setEmail('user@example.com');
        $user->setFirstname('John');
        $user->setLastname('Doe');
        $user->setPassword($this->passwordHasher->hashPassword($user, 'user123'));
        $manager->persist($user);

        $cat1 = new Category();
        $cat1->setTitle('Top');
        $manager->persist($cat1);

        $cat2 = new Category();
        $cat2->setTitle('Bottom');
        $manager->persist($cat2);

        $cat3 = new Category();
        $cat3->setTitle('Accessoires');
        $manager->persist($cat3);

        $cat4 = new Category();
        $cat4->setTitle('Bijoux');
        $manager->persist($cat4);

        $cat5 = new Category();
        $cat5->setTitle('Robes');
        $manager->persist($cat5);

        $p1 = new Product();
        $p1->setTitlz('Chemise Rouge Structuré');
        $p1->setContent('Chemise Rouge cintrée en laine mélangée. Coupe ajustée avec épaules structurées. Doublure satinée, parfait pour un look professionnel chic.');
        $p1->setCategory($cat1);
        $p1->setImageUrl('/images/products/Chemise-Rouge.jpg');
        $manager->persist($p1);

        $p2 = new Product();
        $p2->setTitlz('Chemise Blanche');
        $p2->setContent('Chemise élégante. Col italien, manches longues ajustables. Coupe fluide et sophistiquée. Idéale sous un blazer ou seule.');
        $p2->setCategory($cat1);
        $p2->setImageUrl('/images/products/Chemise-Blanche.jpg');
        $manager->persist($p2);

        $p3 = new Product();
        $p3->setTitlz('Chemise Bleu');
        $p3->setContent('Haut moderne avec détail symétrique. Tissu stretch confortable. Couleur Bleu intense. Parfait pour ajouter une touche de chic au bureau.');
        $p3->setCategory($cat1);
        $p3->setImageUrl('/images/products/Chemise-Bleu.jpg');
        $manager->persist($p3);

        $p4 = new Product();
        $p4->setTitlz('Pantalon Tailleur Noir');
        $p4->setContent('Pantalon droit taille haute. Tissu premium avec pli marqué. Poches italiennes et fermeture invisible. Coupe parfaite pour allonger la silhouette.');
        $p4->setCategory($cat2);
        $p4->setImageUrl('/images/products/Pantalon-Noir.jpg');
        $manager->persist($p4);

        $p5 = new Product();
        $p5->setTitlz('Jupe Sirene Noir');
        $p5->setContent('Jupe sirene longue. Taille haute, fente arrière discrète. Élégance et confort au quotidien.');
        $p5->setCategory($cat2);
        $p5->setImageUrl('/images/products/Jupe-Noir.jpg');
        $manager->persist($p5);

        $p6 = new Product();
        $p6->setTitlz('Pantalon Gris');
        $p6->setContent('Pantalon taille basse. Tissu léger avec tombé impeccable. Taille élastiquée confortable. Style minimaliste et moderne.');
        $p6->setCategory($cat2);
        $p6->setImageUrl('/images/products/Pantalon-Gris.jpg');
        $manager->persist($p6);

        $p7 = new Product();
        $p7->setTitlz('Sac Rouge Structuré');
        $p7->setContent('Sac à main en rouge brillant. Compartiments unique avec fermeture aimantée. Bandoulière amovible. Design intemporel et professionnel.');
        $p7->setCategory($cat3);
        $p7->setImageUrl('/images/products/Sac-Rouge.jpg');
        $manager->persist($p7);

        $p8 = new Product();
        $p8->setTitlz('Ceinture Fine Noir');
        $p8->setContent('Ceinture élégante avec boucle minimaliste. Métal argenté mat. Ajustable, s\'adapte à toutes les tailles. Rehausse n\'importe quelle tenue.');
        $p8->setCategory($cat3);
        $p8->setImageUrl('/images/products/Ceinture-Noir.jpg');
        $manager->persist($p8);

        $p9 = new Product();
        $p9->setTitlz('Collier Chaîne Argenté');
        $p9->setContent('Collier fin en argent 925. Chaîne délicate avec fermoir sécurisé. Design minimaliste et chic. Se porte seul ou en accumulation.');
        $p9->setCategory($cat4);
        $p9->setImageUrl('/images/products/Collier-Argente.jpg');
        $manager->persist($p9);

        $p10 = new Product();
        $p10->setTitlz('Boucles d\'Oreilles Argenté');
        $p10->setContent('Boucles classiques avec croix. Monture argenté hypoallergénique. Élégance et intemporelle. Parfaites au quotidien.');
        $p10->setCategory($cat4);
        $p10->setImageUrl('/images/products/Boucles-Oreilles.jpg');
        $manager->persist($p10);

        $p11 = new Product();
        $p11->setTitlz('Bracelet Rouge');
        $p11->setContent('Bracelet statement en résine rouge. Finition laquée brillante. Design contemporain et audacieux. Apporte la touche finale à votre look.');
        $p11->setCategory($cat4);
        $p11->setImageUrl('/images/products/Bracelet-Rouge.jpg');
        $manager->persist($p11);

        $p12 = new Product();
        $p12->setTitlz('Robe Rouge');
        $p12->setContent('Robe élégante longueur. Coupe ajustée avec ceinture marquée. Coupe droite moderne et confortable.');
        $p12->setCategory($cat5);
        $p12->setImageUrl('/images/products/Robe-Rouge.jpg');
        $manager->persist($p12);

        $p13 = new Product();
        $p13->setTitlz('Robe Chemise Noir');
        $p13->setContent('Robe chemise intemporelle. Popeline de coton premium. Boutons nacrés et col classique. Polyvalente du bureau au cocktail.');
        $p13->setCategory($cat5);
        $p13->setImageUrl('/images/products/Robe-Noir.jpg');
        $manager->persist($p13);

        $manager->flush();
    }
}