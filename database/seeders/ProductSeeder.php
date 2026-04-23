<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $userId = 1;

        $products = [

            // ── Électronique (category_id: 1) ──
            ['name'=>'iPhone 15 Pro','category_id'=>1,'price'=>3299,'stock'=>15,'description'=>'Smartphone Apple avec puce A17 Pro, écran Super Retina XDR 6.1 pouces.'],
            ['name'=>'Samsung Galaxy S24','category_id'=>1,'price'=>2799,'stock'=>20,'description'=>'Smartphone Samsung avec processeur Snapdragon 8 Gen 3, caméra 200MP.'],
            ['name'=>'MacBook Pro M3','category_id'=>1,'price'=>7499,'stock'=>8,'description'=>'Laptop Apple avec puce M3, écran Liquid Retina 14 pouces, 18h batterie.'],
            ['name'=>'Dell XPS 15','category_id'=>1,'price'=>5299,'stock'=>10,'description'=>'Laptop Dell avec Intel Core i7, écran OLED 15.6 pouces, 32GB RAM.'],
            ['name'=>'iPad Air M2','category_id'=>1,'price'=>2199,'stock'=>12,'description'=>'Tablette Apple avec puce M2, écran Liquid Retina 11 pouces.'],
            ['name'=>'AirPods Pro 2','category_id'=>1,'price'=>899,'stock'=>30,'description'=>'Écouteurs sans fil Apple avec réduction de bruit active, son spatial.'],
            ['name'=>'Sony WH-1000XM5','category_id'=>1,'price'=>1099,'stock'=>18,'description'=>'Casque Sony avec réduction de bruit leader du marché, 30h autonomie.'],
            ['name'=>'Samsung 4K QLED 55"','category_id'=>1,'price'=>3499,'stock'=>6,'description'=>'TV Samsung QLED 55 pouces, 4K, HDR, Smart TV avec Tizen OS.'],
            ['name'=>'PlayStation 5','category_id'=>1,'price'=>1999,'stock'=>5,'description'=>'Console Sony PS5 avec SSD ultra-rapide, manette DualSense haptique.'],
            ['name'=>'Xbox Series X','category_id'=>1,'price'=>1899,'stock'=>7,'description'=>'Console Microsoft Xbox Series X, 4K, 120fps, 1TB SSD.'],
            ['name'=>'Canon EOS R6 Mark II','category_id'=>1,'price'=>6299,'stock'=>4,'description'=>'Appareil photo hybride Canon 24MP, vidéo 4K 60fps, stabilisation 8 stops.'],
            ['name'=>'GoPro Hero 12','category_id'=>1,'price'=>1299,'stock'=>22,'description'=>'Caméra action étanche, vidéo 5.3K, stabilisation HyperSmooth 6.0.'],
            ['name'=>'Xiaomi Redmi Note 13','category_id'=>1,'price'=>799,'stock'=>35,'description'=>'Smartphone Xiaomi 6.67 pouces, caméra 108MP, batterie 5000mAh.'],
            ['name'=>'Apple Watch Series 9','category_id'=>1,'price'=>1599,'stock'=>14,'description'=>'Montre connectée Apple avec puce S9, écran Always-On Retina.'],
            ['name'=>'Logitech MX Master 3S','category_id'=>1,'price'=>499,'stock'=>40,'description'=>'Souris sans fil ergonomique, 8000 DPI, compatible multi-appareils.'],
            ['name'=>'Samsung SSD 1TB','category_id'=>1,'price'=>349,'stock'=>50,'description'=>'Disque SSD Samsung 970 EVO Plus 1TB, vitesse 3500 MB/s.'],
            ['name'=>'Nvidia RTX 4070','category_id'=>1,'price'=>2499,'stock'=>9,'description'=>'Carte graphique Nvidia GeForce RTX 4070, 12GB GDDR6X, ray tracing.'],
            ['name'=>'Bose SoundLink Max','category_id'=>1,'price'=>749,'stock'=>25,'description'=>'Enceinte Bluetooth portable Bose, son premium 360°, étanche IPX4.'],
            ['name'=>'Ring Doorbell Pro 2','category_id'=>1,'price'=>599,'stock'=>16,'description'=>'Sonnette connectée HD, vision nocturne, détection de mouvement.'],
            ['name'=>'Kindle Paperwhite','category_id'=>1,'price'=>449,'stock'=>28,'description'=>'Liseuse Amazon 6.8 pouces, éclairage réglable, étanche, 10 semaines batterie.'],

            // ── Mode & Vêtements (category_id: 2) ──
            ['name'=>'Nike Air Max 270','category_id'=>2,'price'=>799,'stock'=>25,'description'=>'Chaussures de running Nike avec amorti Air Max, design moderne.'],
            ['name'=>'Adidas Ultraboost 23','category_id'=>2,'price'=>899,'stock'=>20,'description'=>'Chaussures running Adidas avec semelle Boost, retour énergie maximal.'],
            ['name'=>'Levi\'s 501 Original','category_id'=>2,'price'=>349,'stock'=>40,'description'=>'Jean Levi\'s 501 coupe droite classique, denim 100% coton.'],
            ['name'=>'Veste The North Face','category_id'=>2,'price'=>1299,'stock'=>15,'description'=>'Veste imperméable The North Face DryVent, isolation ThermoBall.'],
            ['name'=>'T-shirt Ralph Lauren','category_id'=>2,'price'=>249,'stock'=>60,'description'=>'T-shirt polo Ralph Lauren 100% coton piqué, coupe classique.'],
            ['name'=>'Sac à main Zara','category_id'=>2,'price'=>399,'stock'=>30,'description'=>'Sac à main Zara en cuir synthétique, bandoulière réglable.'],
            ['name'=>'Montre Casio G-Shock','category_id'=>2,'price'=>699,'stock'=>18,'description'=>'Montre Casio G-Shock résistante aux chocs, étanche 200m, solaire.'],
            ['name'=>'Lunettes Ray-Ban Wayfarer','category_id'=>2,'price'=>899,'stock'=>22,'description'=>'Lunettes de soleil Ray-Ban Wayfarer, verres polarisés UV400.'],
            ['name'=>'Sweat à capuche Champion','category_id'=>2,'price'=>299,'stock'=>45,'description'=>'Sweat Champion fleece, logo brodé, coupe oversize tendance.'],
            ['name'=>'Robe Mango fleurie','category_id'=>2,'price'=>279,'stock'=>35,'description'=>'Robe Mango imprimé floral, tissu léger, idéale pour l\'été.'],
            ['name'=>'Chaussures Converse All Star','category_id'=>2,'price'=>449,'stock'=>50,'description'=>'Baskets Converse Chuck Taylor All Star, toile classique.'],
            ['name'=>'Vans Old Skool','category_id'=>2,'price'=>399,'stock'=>45,'description'=>'Chaussures Vans Old Skool en suède et toile, semelle waffle.'],
            ['name'=>'Ceinture cuir Tommy','category_id'=>2,'price'=>199,'stock'=>55,'description'=>'Ceinture cuir véritable Tommy Hilfiger, boucle dorée classique.'],
            ['name'=>'Écharpe Burberry','category_id'=>2,'price'=>1599,'stock'=>10,'description'=>'Écharpe Burberry en laine cachemire, motif tartan iconique.'],
            ['name'=>'Casquette New Era 59Fifty','category_id'=>2,'price'=>249,'stock'=>38,'description'=>'Casquette fitted New Era 59Fifty, broderie équipe NBA.'],
            ['name'=>'Parka Columbia','category_id'=>2,'price'=>1499,'stock'=>12,'description'=>'Parka Columbia imperméable, doublure amovible, capuche ajustable.'],
            ['name'=>'Short de bain Quiksilver','category_id'=>2,'price'=>179,'stock'=>42,'description'=>'Short de bain Quiksilver, séchage rapide, cordon de serrage.'],
            ['name'=>'Sac à dos Eastpak','category_id'=>2,'price'=>349,'stock'=>28,'description'=>'Sac à dos Eastpak Padded Pak\'r 24L, garantie 30 ans.'],
            ['name'=>'Chaussettes Nike 3-pack','category_id'=>2,'price'=>79,'stock'=>80,'description'=>'Pack 3 paires chaussettes Nike Everyday Plus, amorti medium.'],
            ['name'=>'Manteau H&M Premium','category_id'=>2,'price'=>699,'stock'=>16,'description'=>'Manteau H&M Premium laine mélangée, coupe cintrée élégante.'],

            // ── Maison & Déco (category_id: 3) ──
            ['name'=>'Canapé 3 places IKEA','category_id'=>3,'price'=>2499,'stock'=>5,'description'=>'Canapé IKEA KIVIK 3 places, housse lavable, confort optimal.'],
            ['name'=>'Lampe de bureau Philips Hue','category_id'=>3,'price'=>599,'stock'=>20,'description'=>'Lampe bureau connectée Philips Hue, 16 millions de couleurs, app.'],
            ['name'=>'Cafetière Nespresso Vertuo','category_id'=>3,'price'=>1199,'stock'=>15,'description'=>'Machine à café Nespresso Vertuo, capsules, crema parfaite.'],
            ['name'=>'Robot cuisine Thermomix','category_id'=>3,'price'=>5499,'stock'=>4,'description'=>'Robot cuiseur Thermomix TM6, 22 fonctions, recettes guidées.'],
            ['name'=>'Aspirateur Dyson V15','category_id'=>3,'price'=>2299,'stock'=>8,'description'=>'Aspirateur balai Dyson V15 Detect, laser anti-poussière, 60min.'],
            ['name'=>'Plante artificielle ficus','category_id'=>3,'price'=>299,'stock'=>25,'description'=>'Plante artificielle ficus 150cm, pot inclus, aspect naturel.'],
            ['name'=>'Miroir rond doré 60cm','category_id'=>3,'price'=>449,'stock'=>18,'description'=>'Miroir rond cadre métal doré 60cm, style moderne scandinave.'],
            ['name'=>'Coussin velours 45x45','category_id'=>3,'price'=>89,'stock'=>60,'description'=>'Coussin décoratif en velours, garnissage polyester, lavable.'],
            ['name'=>'Bougie parfumée Yankee','category_id'=>3,'price'=>149,'stock'=>50,'description'=>'Bougie parfumée Yankee Candle grand format, 150h combustion.'],
            ['name'=>'Cadre photo 40x50','category_id'=>3,'price'=>129,'stock'=>40,'description'=>'Cadre photo bois naturel 40x50cm, vitre anti-reflet.'],
            ['name'=>'Tapis berbère 160x230','category_id'=>3,'price'=>1299,'stock'=>7,'description'=>'Tapis berbère fait main 160x230cm, laine naturelle, motifs géométriques.'],
            ['name'=>'Rideau occultant 140x260','category_id'=>3,'price'=>249,'stock'=>30,'description'=>'Rideau occultant velours, isolation thermique et phonique.'],
            ['name'=>'Étagère murale bois','category_id'=>3,'price'=>199,'stock'=>22,'description'=>'Étagère murale en bois de chêne, 3 niveaux, fixation invisible.'],
            ['name'=>'Robot aspirateur iRobot','category_id'=>3,'price'=>1799,'stock'=>9,'description'=>'Aspirateur robot iRobot Roomba i7+, vidage automatique, cartographie.'],
            ['name'=>'Mixeur Vitamix E310','category_id'=>3,'price'=>1999,'stock'=>6,'description'=>'Blender professionnel Vitamix, moteur 1400W, 10 vitesses.'],
            ['name'=>'Poêle Tefal Ingenio','category_id'=>3,'price'=>299,'stock'=>35,'description'=>'Poêle Tefal Ingenio 28cm, revêtement antiadhésif Titanium, amovible.'],
            ['name'=>'Vase céramique artisanal','category_id'=>3,'price'=>179,'stock'=>28,'description'=>'Vase céramique fait main, finition mate, hauteur 30cm.'],
            ['name'=>'Horloge murale design','category_id'=>3,'price'=>229,'stock'=>20,'description'=>'Horloge murale métal noir 60cm, style industriel, silencieuse.'],
            ['name'=>'Parure de lit 200x200','category_id'=>3,'price'=>399,'stock'=>15,'description'=>'Parure de lit percale de coton 200 fils, housse + 2 taies.'],
            ['name'=>'Porte-manteau entrée','category_id'=>3,'price'=>349,'stock'=>12,'description'=>'Porte-manteau entrée bois et métal, 8 crochets, tablette haute.'],

            // ── Livres (category_id: 4) ──
            ['name'=>'Dune - Frank Herbert','category_id'=>4,'price'=>89,'stock'=>30,'description'=>'Chef-d\'œuvre de la science-fiction, saga épique sur la planète Arrakis.'],
            ['name'=>'Le Petit Prince','category_id'=>4,'price'=>59,'stock'=>50,'description'=>'Œuvre poétique d\'Antoine de Saint-Exupéry, édition illustrée.'],
            ['name'=>'Harry Potter T1','category_id'=>4,'price'=>79,'stock'=>45,'description'=>'Harry Potter à l\'école des sorciers, J.K. Rowling, édition reliée.'],
            ['name'=>'1984 - George Orwell','category_id'=>4,'price'=>69,'stock'=>35,'description'=>'Roman dystopique culte sur la surveillance totalitaire et la liberté.'],
            ['name'=>'Le Seigneur des Anneaux','category_id'=>4,'price'=>199,'stock'=>20,'description'=>'Trilogie complète Tolkien en coffret, édition illustrée collector.'],
            ['name'=>'Sapiens - Yuval Harari','category_id'=>4,'price'=>129,'stock'=>25,'description'=>'Une brève histoire de l\'humanité, best-seller mondial traduit en 45 langues.'],
            ['name'=>'L\'Alchimiste - Coelho','category_id'=>4,'price'=>79,'stock'=>40,'description'=>'Roman philosophique de Paulo Coelho sur la quête de sa légende personnelle.'],
            ['name'=>'Atomic Habits','category_id'=>4,'price'=>149,'stock'=>28,'description'=>'James Clear - Méthode pour construire de bonnes habitudes et éliminer les mauvaises.'],
            ['name'=>'Clean Code - R. Martin','category_id'=>4,'price'=>219,'stock'=>18,'description'=>'Guide de référence pour écrire du code propre et maintenable.'],
            ['name'=>'Le Monde de Sophie','category_id'=>4,'price'=>99,'stock'=>22,'description'=>'Roman philosophique de Jostein Gaarder, initiation à la philosophie.'],
            ['name'=>'Les Misérables - Hugo','category_id'=>4,'price'=>149,'stock'=>16,'description'=>'Chef-d\'œuvre de Victor Hugo, édition intégrale illustrée.'],
            ['name'=>'Thinking Fast and Slow','category_id'=>4,'price'=>159,'stock'=>20,'description'=>'Daniel Kahneman - Psychologie de la décision, prix Nobel d\'économie.'],
            ['name'=>'Le Comte de Monte-Cristo','category_id'=>4,'price'=>169,'stock'=>14,'description'=>'Roman d\'Alexandre Dumas, édition intégrale, aventure et vengeance.'],
            ['name'=>'Rich Dad Poor Dad','category_id'=>4,'price'=>129,'stock'=>32,'description'=>'Robert Kiyosaki - Leçons financières pour devenir riche et indépendant.'],
            ['name'=>'L\'Art de la guerre','category_id'=>4,'price'=>69,'stock'=>38,'description'=>'Sun Tzu - Traité de stratégie militaire, applicable en business et vie.'],
            ['name'=>'Cosmos - Carl Sagan','category_id'=>4,'price'=>179,'stock'=>15,'description'=>'Voyage à travers l\'univers avec Carl Sagan, édition illustrée magnifique.'],
            ['name'=>'Zero to One - Thiel','category_id'=>4,'price'=>139,'stock'=>24,'description'=>'Peter Thiel - Comment construire une startup qui change le monde.'],
            ['name'=>'Fahrenheit 451','category_id'=>4,'price'=>79,'stock'=>30,'description'=>'Ray Bradbury - Dystopie sur la censure et la destruction des livres.'],
            ['name'=>'La Bible - Édition illustrée','category_id'=>4,'price'=>299,'stock'=>10,'description'=>'Bible complète édition illustrée, reliure cuir, texte TOB.'],
            ['name'=>'Deep Work - Cal Newport','category_id'=>4,'price'=>139,'stock'=>26,'description'=>'Règles pour réussir dans une économie distraite, productivité maximale.'],

            // ── Sport & Loisirs (category_id: 5) ──
            ['name'=>'Vélo de route Trek Émonda','category_id'=>5,'price'=>4999,'stock'=>4,'description'=>'Vélo route Trek Émonda AL5, cadre aluminium, Shimano 105 22v.'],
            ['name'=>'Tapis de course NordicTrack','category_id'=>5,'price'=>3299,'stock'=>5,'description'=>'Tapis de course NordicTrack T8.5S, 0-20 km/h, inclinaison motorisée.'],
            ['name'=>'Kayak gonflable Intex','category_id'=>5,'price'=>1299,'stock'=>8,'description'=>'Kayak gonflable Intex 2 places, 312cm, pagaies et pompe incluses.'],
            ['name'=>'Raquette tennis Wilson','category_id'=>5,'price'=>699,'stock'=>15,'description'=>'Raquette tennis Wilson Blade 98, cadre carbone, contrôle précis.'],
            ['name'=>'Ballon football Nike','category_id'=>5,'price'=>149,'stock'=>40,'description'=>'Ballon football Nike Premier League, taille 5, revêtement texturé.'],
            ['name'=>'Sac de frappe Everlast','category_id'=>5,'price'=>899,'stock'=>10,'description'=>'Sac de frappe Everlast 70lbs, cuir synthétique, remplissage sable.'],
            ['name'=>'Yoga mat Manduka PRO','category_id'=>5,'price'=>499,'stock'=>20,'description'=>'Tapis yoga professionnel Manduka PRO 6mm, antidérapant, durable.'],
            ['name'=>'Haltères réglables Bowflex','category_id'=>5,'price'=>2299,'stock'=>6,'description'=>'Paire d\'haltères réglables Bowflex 552, 2-24kg par haltère.'],
            ['name'=>'Drone DJI Mini 4 Pro','category_id'=>5,'price'=>3199,'stock'=>5,'description'=>'Drone DJI Mini 4 Pro, caméra 4K HDR, 34min vol, < 249g.'],
            ['name'=>'Planche de surf 7\'','category_id'=>5,'price'=>1999,'stock'=>6,'description'=>'Planche de surf 7 pieds, mousse EPS, idéale débutants.'],
            ['name'=>'Tent camping 4 places','category_id'=>5,'price'=>799,'stock'=>12,'description'=>'Tente camping 4 places Quechua MH100, montage 2min, imperméable.'],
            ['name'=>'Sac à dos randonnée 50L','category_id'=>5,'price'=>649,'stock'=>18,'description'=>'Sac à dos Osprey Atmos 50L, suspension anti-gravité, ceinture ergonomique.'],
            ['name'=>'Montre GPS Garmin Fenix 7','category_id'=>5,'price'=>3299,'stock'=>7,'description'=>'Montre sport GPS Garmin Fenix 7, multi-sport, cartographie, 18 jours.'],
            ['name'=>'Vélo électrique Cube','category_id'=>5,'price'=>6999,'stock'=>3,'description'=>'Vélo électrique Cube Reaction Hybrid, moteur Bosch 85Nm, 625Wh.'],
            ['name'=>'Piscine hors-sol Bestway','category_id'=>5,'price'=>1499,'stock'=>5,'description'=>'Piscine hors-sol Bestway 366x76cm, pompe filtration incluse.'],
            ['name'=>'Skis Rossignol Experience','category_id'=>5,'price'=>2299,'stock'=>8,'description'=>'Skis Rossignol Experience 80 Carbon, fixations SPX 12, 170cm.'],
            ['name'=>'Canne à pêche Shimano','category_id'=>5,'price'=>499,'stock'=>22,'description'=>'Canne à pêche Shimano Catana 270cm, moulinet Sedona 2500.'],
            ['name'=>'Gants de vélo Castelli','category_id'=>5,'price'=>149,'stock'=>35,'description'=>'Gants cyclisme Castelli Roubaix Gel 2, doublure thermique, grip gel.'],
            ['name'=>'Échecs magnétiques','category_id'=>5,'price'=>199,'stock'=>28,'description'=>'Jeu d\'échecs magnétique 38cm, pièces lestées, plateau pliable.'],
            ['name'=>'Ballon basketball Spalding','category_id'=>5,'price'=>129,'stock'=>32,'description'=>'Ballon basketball Spalding TF-500 taille 7, cuir composite.'],

            // ── Beauté & Santé (category_id: 6) ──
            ['name'=>'Sérum Vitamine C L\'Oréal','category_id'=>6,'price'=>199,'stock'=>35,'description'=>'Sérum visage L\'Oréal Revitalift 12% Vitamine C pure, éclat et fermeté.'],
            ['name'=>'Parfum Chanel N°5','category_id'=>6,'price'=>1299,'stock'=>12,'description'=>'Eau de parfum Chanel N°5 100ml, fragrance florale aldéhydée iconique.'],
            ['name'=>'Palette maquillage Urban Decay','category_id'=>6,'price'=>599,'stock'=>18,'description'=>'Palette Naked3 Urban Decay, 12 fards rose gold, finis mat et brillant.'],
            ['name'=>'Crème hydratante Nivea','category_id'=>6,'price'=>89,'stock'=>60,'description'=>'Crème visage Nivea Soft 200ml, hydratation 24h, vitamine E.'],
            ['name'=>'Masque capillaire Kérastase','category_id'=>6,'price'=>349,'stock'=>22,'description'=>'Masque cheveux Kérastase Nutritive 200ml, nutrition profonde.'],
            ['name'=>'Brosse à dents Oral-B iO9','category_id'=>6,'price'=>999,'stock'=>14,'description'=>'Brosse électrique Oral-B iO Series 9, IA détection zones, 7 modes.'],
            ['name'=>'Huile argan bio Nuxe','category_id'=>6,'price'=>249,'stock'=>30,'description'=>'Huile Prodigieuse Nuxe multi-fonctions, visage corps cheveux, 100ml.'],
            ['name'=>'Rouge à lèvres MAC','category_id'=>6,'price'=>179,'stock'=>40,'description'=>'Rouge à lèvres MAC Satin, tenue 8h, formule hydratante, 36 teintes.'],
            ['name'=>'Fond de teint Fenty Beauty','category_id'=>6,'price'=>299,'stock'=>25,'description'=>'Fond de teint Pro Filt\'r Fenty, tenue 24h, 50 teintes inclusives.'],
            ['name'=>'Gel douche L\'Occitane','category_id'=>6,'price'=>149,'stock'=>45,'description'=>'Gel douche L\'Occitane Amande, douceur enveloppante, parfum gourmand.'],
            ['name'=>'Supplément Oméga-3','category_id'=>6,'price'=>199,'stock'=>38,'description'=>'Oméga-3 premium 1000mg, 90 capsules, certifié IFOS, sans mercure.'],
            ['name'=>'Épilateur Braun Silk-épil','category_id'=>6,'price'=>699,'stock'=>10,'description'=>'Épilateur Braun Silk-épil 9, 40 pinces, utilisable sous l\'eau.'],
            ['name'=>'Fond de teint Dior','category_id'=>6,'price'=>499,'stock'=>15,'description'=>'Fond de teint Dior Backstage Face & Body, couvrance modulable.'],
            ['name'=>'Shampoing Kérastase','category_id'=>6,'price'=>279,'stock'=>28,'description'=>'Shampoing Kérastase Bain Satin 250ml, cheveux secs et sensibilisés.'],
            ['name'=>'Collagène marin bio','category_id'=>6,'price'=>299,'stock'=>32,'description'=>'Collagène marin hydrolysé 10g/dose, peau ferme, articulations.'],
            ['name'=>'Coffret cadeau Rituals','category_id'=>6,'price'=>599,'stock'=>16,'description'=>'Coffret Rituals The Ritual of Sakura, gel douche + lait corps + bougie.'],
            ['name'=>'Crème solaire SPF50 Bioderma','category_id'=>6,'price'=>179,'stock'=>42,'description'=>'Crème solaire Bioderma Photoderm MAX SPF50+, texture légère, waterproof.'],
            ['name'=>'Vitamines C 1000mg','category_id'=>6,'price'=>129,'stock'=>55,'description'=>'Vitamine C 1000mg effervescente, 20 comprimés, immunité et tonus.'],
            ['name'=>'Masque visage argile','category_id'=>6,'price'=>99,'stock'=>48,'description'=>'Masque argile purifiante L\'Occitane, pores resserrés, teint net.'],
            ['name'=>'Parfum Dior Sauvage','category_id'=>6,'price'=>1199,'stock'=>10,'description'=>'Eau de toilette Dior Sauvage 100ml, fragrance fraîche et boisée.'],
        ];

        foreach ($products as $p) {
            DB::table('products')->insert([
                'title'       => $p['name'],
                'slug'        => Str::slug($p['name']) . '-' . Str::random(4),
                'description' => $p['description'],
                'price'       => $p['price'],
                'stock'       => $p['stock'],
                'category_id' => $p['category_id'],
                'user_id'     => $userId,
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }
    }
}