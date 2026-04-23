<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =============================================
        // 1. Utilisateurs
        // =============================================

        $admin = User::create([
            'name'              => 'Administrateur',
            'email'             => 'admin@shop.com',
            'password'          => Hash::make('password'),
            'role'              => 'admin',
            'email_verified_at' => now(),
        ]);

        $user1 = User::create([
            'name'              => 'Ahmed Ben Ali',
            'email'             => 'ahmed@shop.com',
            'password'          => Hash::make('password'),
            'role'              => 'user',
            'email_verified_at' => now(),
            'phone'             => '+216 20 123 456',
            'address'           => 'Rue de la République, Tunis',
        ]);

        $user2 = User::create([
            'name'              => 'Fatima Trabelsi',
            'email'             => 'fatima@shop.com',
            'password'          => Hash::make('password'),
            'role'              => 'user',
            'email_verified_at' => now(),
            'phone'             => '+216 55 987 654',
            'address'           => 'Avenue Habib Bourguiba, Sfax',
        ]);

        $user3 = User::create([
            'name'              => 'Youssef Gharbi',
            'email'             => 'youssef@shop.com',
            'password'          => Hash::make('password'),
            'role'              => 'user',
            'email_verified_at' => now(),
        ]);

        // =============================================
        // 2. Catégories
        // =============================================

        $categories = collect([
            ['name' => 'Électronique',    'description' => 'Smartphones, laptops, accessoires tech'],
            ['name' => 'Mode & Vêtements','description' => 'Vêtements, chaussures, accessoires'],
            ['name' => 'Maison & Déco',   'description' => 'Mobilier, décorations, ustensiles'],
            ['name' => 'Livres',          'description' => 'Romans, manuels, bandes dessinées'],
            ['name' => 'Sport & Loisirs', 'description' => 'Équipements sportifs, jeux, loisirs'],
            ['name' => 'Beauté & Santé',  'description' => 'Cosmétiques, soins, bien-être'],
        ])->map(function ($data) {
            return Category::create([
                ...$data,
                'slug'      => Str::slug($data['name']),
                'is_active' => true,
            ]);
        });

        [$elec, $mode, $maison, $livres, $sport, $beaute] = $categories;

        // =============================================
        // 3. Produits
        // =============================================

        $productsData = [
            // Électronique
            ['user_id' => $user1->id, 'category_id' => $elec->id,   'title' => 'iPhone 15 Pro 256GB', 'price' => 3299.00, 'stock' => 15, 'description' => 'Le dernier iPhone avec puce A17 Pro, écran Super Retina XDR 6.1", caméra 48MP, titane naturel. Garantie constructeur 1 an incluse.'],
            ['user_id' => $user2->id, 'category_id' => $elec->id,   'title' => 'MacBook Air M3 13"',  'price' => 4599.00, 'stock' => 8,  'description' => 'MacBook Air avec puce Apple M3, 8Go RAM, 256Go SSD. Autonomie de 18h. Léger et ultra performant pour les professionnels.'],
            ['user_id' => $user1->id, 'category_id' => $elec->id,   'title' => 'Samsung Galaxy S24', 'price' => 2499.00, 'stock' => 20, 'description' => 'Galaxy S24 avec processeur Snapdragon 8 Gen 3, écran Dynamic AMOLED 6.2", triple caméra 50MP. 5G.'],
            ['user_id' => $user3->id, 'category_id' => $elec->id,   'title' => 'AirPods Pro 2ème Gen','price' => 799.00,  'stock' => 30, 'description' => 'Écouteurs sans fil avec réduction de bruit active, audio spatial, boîtier MagSafe. Autonomie 30h.'],
            ['user_id' => $user1->id, 'category_id' => $elec->id,   'title' => 'Écran Dell 27" 4K',  'price' => 1399.00, 'stock' => 10, 'description' => 'Moniteur Dell UltraSharp 27 pouces, résolution 4K UHD, dalle IPS, 99% sRGB, USB-C 90W.'],

            // Mode
            ['user_id' => $user2->id, 'category_id' => $mode->id,   'title' => 'Veste en cuir premium', 'price' => 450.00, 'stock' => 12, 'description' => 'Veste en cuir véritable tannage végétal, coupe slim, doublure en soie. Disponible en noir et brun.'],
            ['user_id' => $user3->id, 'category_id' => $mode->id,   'title' => 'Sneakers Nike Air Max', 'price' => 320.00, 'stock' => 25, 'description' => 'Nike Air Max 270, amorti maximum, semelle Air visible. Coloris : blanc/noir. Pointures 39-47.'],
            ['user_id' => $user1->id, 'category_id' => $mode->id,   'title' => 'Robe de soirée élégante', 'price' => 280.00, 'stock' => 8, 'description' => 'Robe longue en satin de soie, col en V, fermeture dos. Parfaite pour les occasions spéciales.'],

            // Maison
            ['user_id' => $user2->id, 'category_id' => $maison->id, 'title' => 'Canapé 3 places tissu', 'price' => 1250.00, 'stock' => 5, 'description' => 'Canapé moderne 3 places en tissu velours, structure en bois massif. Couleur: gris anthracite. Livraison gratuite.'],
            ['user_id' => $user3->id, 'category_id' => $maison->id, 'title' => 'Lampe design LED',     'price' => 185.00,  'stock' => 20, 'description' => 'Lampe architecturale LED, bras articulé, 3 températures de couleur, intensité réglable. Base en marbre.'],

            // Livres
            ['user_id' => $user1->id, 'category_id' => $livres->id, 'title' => 'Clean Code - Robert C. Martin', 'price' => 75.00, 'stock' => 40, 'description' => "Le guide de référence pour écrire du code propre, maintenable et lisible. Traduit en arabe et français. 431 pages."],
            ['user_id' => $user3->id, 'category_id' => $livres->id, 'title' => 'Laravel Up & Running',  'price' => 85.00,  'stock' => 35, 'description' => "Maîtrisez Laravel de A à Z avec ce guide complet. Couverture de Laravel 10. Exemples pratiques inclus."],

            // Sport
            ['user_id' => $user2->id, 'category_id' => $sport->id,  'title' => 'Vélo de route carbone', 'price' => 3800.00, 'stock' => 4, 'description' => 'Vélo de route en carbone, groupe Shimano 105 12v, roues en alliage, freins à disque hydrauliques. Taille M.'],
            ['user_id' => $user1->id, 'category_id' => $sport->id,  'title' => 'Tapis de yoga premium',  'price' => 95.00,  'stock' => 50, 'description' => 'Tapis de yoga antidérapant en caoutchouc naturel, épaisseur 6mm, sangle de transport incluse. 183x61cm.'],

            // Beauté
            ['user_id' => $user3->id, 'category_id' => $beaute->id, 'title' => 'Parfum Oud Royal 100ml', 'price' => 220.00, 'stock' => 18, 'description' => 'Parfum oriental aux notes de oud, rose de Damas et ambre. Longue tenue. Flacon luxueux fait main.'],
        ];

        $products = [];
        foreach ($productsData as $data) {
            $products[] = Product::create([
                ...$data,
                'slug'      => Str::slug($data['title']) . '-' . Str::random(5),
                'is_active' => true,
            ]);
        }

        // =============================================
        // 4. Avis / Reviews
        // =============================================

        $reviewsData = [
            [$user2->id, $products[0]->id,  5, 'Excellent téléphone ! Très rapide, photos incroyables. Je recommande vivement.'],
            [$user3->id, $products[0]->id,  4, 'Bonne qualité mais un peu cher. La caméra est exceptionnelle.'],
            [$user1->id, $products[1]->id,  5, 'Le meilleur ordinateur que j\'aie jamais utilisé. Autonomie parfaite.'],
            [$user3->id, $products[2]->id,  4, 'Très bon smartphone Android, interface fluide et belle ergonomie.'],
            [$user2->id, $products[5]->id,  5, 'Veste magnifique, cuir de très bonne qualité. Je l\'adore !'],
            [$user1->id, $products[8]->id,  4, 'Canapé confortable, montage facile, livraison rapide.'],
            [$user2->id, $products[10]->id, 5, 'Livre incontournable pour tout développeur. Transforme votre façon de coder.'],
            [$user3->id, $products[13]->id, 5, 'Tapis super qualité, ne glisse pas du tout, parfait pour le yoga et le pilates.'],
        ];

        foreach ($reviewsData as [$userId, $productId, $rating, $comment]) {
            Review::create([
                'user_id'    => $userId,
                'product_id' => $productId,
                'rating'     => $rating,
                'comment'    => $comment,
            ]);
        }

        // =============================================
        // 5. Commandes de test
        // =============================================

        // Commande 1 — validée
        $order1 = Order::create([
            'user_id'          => $user1->id,
            'total'            => 3299.00 + 799.00,
            'status'           => 'validated',
            'shipping_address' => 'Rue de la République, Tunis 1000',
            'phone'            => '+216 20 123 456',
        ]);
        OrderItem::create(['order_id' => $order1->id, 'product_id' => $products[0]->id, 'quantity' => 1, 'unit_price' => 3299.00]);
        OrderItem::create(['order_id' => $order1->id, 'product_id' => $products[3]->id, 'quantity' => 1, 'unit_price' => 799.00]);

        // Commande 2 — en attente
        $order2 = Order::create([
            'user_id'          => $user2->id,
            'total'            => 1250.00,
            'status'           => 'pending',
            'shipping_address' => 'Avenue Habib Bourguiba, Sfax 3000',
            'phone'            => '+216 55 987 654',
        ]);
        OrderItem::create(['order_id' => $order2->id, 'product_id' => $products[8]->id, 'quantity' => 1, 'unit_price' => 1250.00]);

        // Commande 3 — annulée
        $order3 = Order::create([
            'user_id'          => $user3->id,
            'total'            => 75.00 + 85.00,
            'status'           => 'cancelled',
            'shipping_address' => 'Rue Ibn Khaldoun, Sousse 4000',
            'phone'            => '+216 73 456 789',
        ]);
        OrderItem::create(['order_id' => $order3->id, 'product_id' => $products[10]->id, 'quantity' => 1, 'unit_price' => 75.00]);
        OrderItem::create(['order_id' => $order3->id, 'product_id' => $products[11]->id, 'quantity' => 1, 'unit_price' => 85.00]);

        $this->command->info('✅ Seeding terminé avec succès !');
        $this->command->table(
            ['Rôle', 'Email', 'Mot de passe'],
            [
                ['Admin', 'admin@shop.com',   'password'],
                ['User',  'ahmed@shop.com',   'password'],
                ['User',  'fatima@shop.com',  'password'],
                ['User',  'youssef@shop.com', 'password'],
            ]
        );
    }
}
