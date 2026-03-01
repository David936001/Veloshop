<?php 
 
namespace App\DataFixtures; 
 
use App\Entity\Product; 
use Doctrine\Bundle\FixturesBundle\Fixture; 
use Doctrine\Persistence\ObjectManager; 
 
class ProductFixtures extends Fixture 
{ 
    public function load(ObjectManager $manager): void 
    { 
        $products = [ 
            ['Vélo Mountain X1', 'Vélo tout terrain haute 
performance.', 1200, 'velo1.jpg'], 
            ['Vélo City Pro', 'Idéal pour la ville.', 850, 
'velo2.jpg'], 
            ['Vélo Sport 3000', 'Rapide et léger.', 1500, 
'velo3.jpg'], 
            ['Casque Pro Rider', 'Casque de sécurité premium.', 120, 
'casque1.jpg'], 
            ['Casque Urban Safe', 'Casque léger et confortable.', 
90, 'casque2.jpg'], 
            ['Vélo Enfant Junior', 'Parfait pour les enfants.', 500, 
'velo4.jpg'], 
        ]; 
 
        foreach($products as $p){ 
            $product = new Product(); 
            $product->setNom($p[0]); 
            $product->setDescription($p[1]); 
            $product->setPrix($p[2]); 
            $product->setImage($p[3]); 
            $manager->persist($product); 
        } 
 
        $manager->flush(); 
} 
} 