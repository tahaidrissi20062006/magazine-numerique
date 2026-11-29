-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: mysql-30d595ea-jamalidrissitaha07-b724.e.aivencloud.com    Database: defaultdb
-- ------------------------------------------------------
-- Server version	8.4.11

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `article_user`
--

DROP TABLE IF EXISTS `article_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `article_user` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `article_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `article_user_user_id_article_id_unique` (`user_id`,`article_id`),
  KEY `article_user_article_id_foreign` (`article_id`),
  CONSTRAINT `article_user_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `article_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `article_user`
--

LOCK TABLES `article_user` WRITE;
/*!40000 ALTER TABLE `article_user` DISABLE KEYS */;
INSERT INTO `article_user` VALUES (1,2,1,'2026-11-29 14:32:29','2026-11-29 14:32:29');
/*!40000 ALTER TABLE `article_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `articles`
--

DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `extrait` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `contenu` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `views` bigint unsigned NOT NULL DEFAULT '0',
  `categorie` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`),
  KEY `articles_user_id_foreign` (`user_id`),
  KEY `articles_categorie_index` (`categorie`),
  KEY `articles_created_at_index` (`created_at`),
  KEY `articles_status_index` (`status`),
  KEY `articles_status_created_at_idx` (`status`,`created_at`),
  KEY `articles_status_cat_created_at_idx` (`status`,`categorie`,`created_at`),
  CONSTRAINT `articles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articles`
--

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` VALUES (1,1,'Architecture et patrimoine : la renaissance des médinas historiques','architecture-et-patrimoine-la-renaissance-des-medinas-historiques','Entre préservation des techniques ancestrales et intégration d\'espaces culturels modernes, les quartiers historiques réinventent leur attractivité.','<p><span style=\"background-color: rgb(250, 249, 246); color: rgb(31, 41, 55);\">Véritables joyaux d\'urbanisme bioclimatique, les médinas attirent aujourd\'hui le regard des architectes du monde entier. Leurs ruelles étroites, leurs patios ombragés et l\'utilisation de matériaux locaux comme la chaux et la terre cuite offrent des solutions naturelles face aux défis climatiques actuels.</span></p><p><br></p><p><span style=\"background-color: rgb(250, 249, 246); color: rgb(31, 41, 55);\">De nombreux projets de réhabilitation transforment d\'anciennes demeures en résidences d\'artistes, musées ou maisons d\'hôtes respectueuses du bâti d\'origine. Ce dialogue entre mémoire architecturale et usages contemporains permet de garder ces quartiers vivants et habités.</span></p>','https://images.unsplash.com/photo-1539020140153-e479b8c22e70?w=800&q=80](https://images.unsplash.com/photo-1539020140153-e479b8c22e70?w=800&q=80)',14,'Culture','published','2026-11-29 14:24:36','2026-11-29 17:33:20'),(2,2,'La renaissance de l\'art contemporain au Maroc : entre héritage et modernité','la-renaissance-de-lart-contemporain-au-maroc-entre-heritage-et-modernite','De Rabat à Marrakech, une nouvelle génération d\'artistes plasticiens et de photographes réinvente les codes visuels marocains en mêlant artisanat traditionnel et installations numériques.','<p><span style=\"background-color: rgb(250, 249, 246); color: rgb(31, 41, 55);\">Au cours des dernières années, la scène artistique marocaine a connu un essor remarquable, portée par l\'ouverture de nouveaux musées, de galeries indépendantes et de résidences d\'artistes à Rabat, Casablanca et Marrakech.</span></p><p><br></p><p><span style=\"background-color: rgb(250, 249, 246); color: rgb(31, 41, 55);\">Les créateurs contemporains puisent dans la richesse du patrimoine local — zellige, calligraphie, tissage et architecture — pour proposer des œuvres résolument tournées vers l\'avenir. Loin de se limiter à la peinture classique, cette nouvelle vague explore la photographie documentaire, la sculpture monumentale et l\'art numérique.</span></p><p><br></p><p><span style=\"background-color: rgb(250, 249, 246); color: rgb(31, 41, 55);\">Grâce à des événements internationaux et au dynamisme des espaces culturels, le Maroc s\'impose aujourd\'hui comme un carrefour incontournable de la création contemporaine en Afrique et en Méditerranée.</span></p>','https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?auto=format&fit=crop&w=1200&q=80',0,'Art','published','2026-11-29 14:33:36','2026-11-29 14:33:36'),(4,1,'L\'architecture du calme : comment repenser son espace de travail et son intérieur pour favoriser la concentration','larchitecture-du-calme-comment-repenser-son-espace-de-travail-et-son-interieur-pour-favoriser-la-concentration','Nos environnements quotidiens influencent directement notre clarté mentale et notre niveau de fatigue visuelle. Lumière naturelle, matériaux bruts et ergonomie minimaliste : les principes d\'aménagement qui transforment un simple bureau en véritable sanctuaire de créativité.','<p>Nous passons une part considérable de nos journées devant un écran, souvent dans des espaces encombrés d\'objets disparates, de câbles visibles et d\'éclairages artificiels agressifs. Pourtant, l\'architecture d\'intérieur et la psychologie environnementale montrent que notre cerveau traite en permanence chaque stimulus visuel présent dans notre champ de vision. Un bureau désordonné ou mal éclairé impose une charge cognitive silencieuse qui épuise notre attention bien avant la fin de la journée.</p><p><strong>La matière et la couleur au service de l\'apaisement</strong></p><p>Créer un espace propice à la réflexion, à la lecture ou au travail créatif ne nécessite pas de grands travaux, mais une sélection cohérente des matériaux et des teintes :</p><ol><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Privilégier les textures naturelles :</strong> un plateau de bureau en bois naturel apporte une chaleur organique qui adoucit la froideur métallique des ordinateurs et des écrans, créant un équilibre visuel immédiatement reposant.</li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Choisir une palette chromatique sobre :</strong> des murs aux tons neutres — gris doux, beige minéral ou brun chaleureux — réduisent la fatigue oculaire et mettent en valeur la lumière naturelle sans saturer le regard.</li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Soigner l\'éclairage indirect :</strong> associer la lumière du jour à une lampe d\'appoint à température chaude (autour de 2700 à 3000 kelvins) en soirée préserve le rythme biologique et évite les reflets fatigants sur les écrans.</li></ol><blockquote>« Un espace bien pensé ne cherche pas à impressionner par l\'accumulation d\'objets ; il libère l\'esprit en ne conservant que ce qui est utile, durable et harmonieux. »</blockquote><p><strong>L\'ergonomie invisible : la règle du dégagement</strong></p><p>Libérer la surface du bureau en dissimulant les câbles, en positionnant l\'écran principal à hauteur des yeux et en réservant un espace dégagé pour un carnet ou un livre transforme le rapport quotidien au travail. Cet ordre extérieur devient alors le prolongement naturel d\'une pensée claire, sereine et structurée.</p>','https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?auto=format&fit=crop&w=1200&q=80](https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?auto=format&fit=crop&w=1200&q=80)',1,'Style de vie','published','2026-11-29 17:20:23','2026-11-29 17:28:36'),(5,1,'L\'exploration des exoplanètes et la recherche de biosignatures : ce que les télescopes spatiaux révèlent de l\'Univers','lexploration-des-exoplanetes-et-la-recherche-de-biosignatures-ce-que-les-telescopes-spatiaux-revelent-de-lunivers','Avec plus de cinq mille mondes découverts au-delà de notre système solaire, l\'astrophysique vit un âge d\'or sans précédent. Grâce à la spectroscopie infrarouge de haute précision, les chercheurs analysent désormais l\'atmosphère de planètes lointaines à la recherche d\'indices chimiques de vie.','<p>Pendant des siècles, la question de savoir si d\'autres mondes gravitent autour des étoiles lointaines relevait purement de la philosophie. Depuis la première détection confirmée d\'une exoplanète autour d\'une étoile semblable au Soleil en 1995, l\'astrophysique a franchi un cap vertigineux : plus de 5 700 exoplanètes ont aujourd\'hui été cataloguées dans notre galaxie. Mais la discipline ne se contente plus de compter ces mondes ; elle entre désormais dans l\'ère de leur caractérisation chimique détaillée.</p><p><strong>Comment observer l\'invisible à des années-lumière</strong></p><p>La majorité des exoplanètes étant trop petites et trop proches de leur étoile hôte pour être photographiées directement, les astronomes utilisent la méthode des transits. Lorsqu\'une planète passe exactement entre son étoile et nos télescopes spatiaux, elle provoque une minuscule baisse périodique de luminosité.</p><p>C\'est précisément durant ce transit que la lumière de l\'étoile traverse la fine couche atmosphérique entourant la planète. Chaque gaz présent dans cette atmosphère absorbe des longueurs d\'onde spécifiques, laissant une véritable empreinte digitale dans le spectre lumineux capté par les instruments infrarouges des observatoires spatiaux.</p><p><strong>Les indices recherchés par les astrobiologistes</strong></p><p>Grâce à cette spectroscopie de transmission, les équipes scientifiques scrutent les atmosphères des planètes rocheuses situées dans la « zone habitable » — cette région tempérée où l\'eau peut subsister à l\'état liquide en surface — à la recherche de plusieurs marqueurs clés :</p><ol><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>La vapeur d\'eau et le dioxyde de carbone :</strong> leur présence confirme l\'existence d\'une atmosphère active et d\'un cycle climatique complexe.</li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>L\'équilibre chimique du méthane et de l\'oxygène :</strong> sur Terre, la coexistence durable de ces deux gaz réactifs s\'explique principalement par l\'activité biologique permanente des organismes vivants.</li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Les nuages et aérosols atmosphériques :</strong> leur composition renseigne sur la température réelle, les vents violents et l\'effet de serre qui règnent à la surface de ces mondes lointains.</li></ol><blockquote>« Pour la première fois dans l\'histoire de l\'humanité, nous disposons d\'instruments capables de mesurer la composition chimique de l\'air d\'un monde situé à plusieurs dizaines d\'années-lumière de la Terre. »</blockquote><p><strong>Une nouvelle vision de notre place dans le cosmos</strong></p><p>Au-delà de la quête de vie extraterrestre, l\'étude comparée de ces milliers de systèmes planétaires — des « Jupiter chaudes » aux « super-Terres » océaniques — permet aux chercheurs de comprendre comment notre propre système solaire s\'est formé et pourquoi la Terre a réuni les conditions exceptionnelles qui ont permis l\'émergence de la vie.</p>','https://images.unsplash.com/photo-1548625361-58a9b86aa83b?auto=format&fit=crop&w=1200&q=80](https://images.unsplash.com/photo-1548625361-58a9b86aa83b?auto=format&fit=crop&w=1200&q=80)',1,'Science','published','2026-11-29 17:21:17','2026-11-29 17:28:04'),(6,1,'Éthique, spiritualité et quête de sens dans un monde hyperconnecté : le dialogue permanent entre tradition et modernité','ethique-spiritualite-et-quete-de-sens-dans-un-monde-hyperconnecte-le-dialogue-permanent-entre-tradition-et-modernite','À l\'heure de l\'accélération numérique et des bouleversements technologiques, les grandes traditions spirituelles continuent d\'offrir des repères moraux essentiels. Réflexion sur la place de la contemplation, de la responsabilité éthique et du vivre-ensemble dans les sociétés contemporaines.','<p>Nos sociétés contemporaines disposent d\'une maîtrise technique et scientifique sans équivalent dans l\'histoire humaine. Pourtant, cette abondance d\'outils et d\'informations s\'accompagne fréquemment d\'un sentiment de dispersion intérieure et d\'une interrogation profonde sur la finalité de nos actions. Loin d\'avoir disparu avec la modernité, le questionnement spirituel et religieux se réinvente aujourd\'hui autour d\'enjeux essentiels : la dignité humaine, la justice sociale, la préservation de la création et l\'équilibre intérieur.</p><p><strong>La sagesse du temps long face à l\'instantanéité</strong></p><p>Le rythme numérique impose le culte de l\'urgence permanente, de la réaction immédiate et de la visibilité constante. À l\'opposé, les grandes traditions spirituelles invitent depuis des millénaires à cultiver la patience, le recueillement et la maîtrise de soi. Les pratiques de prière, de méditation, de jeûne ou de lecture contemplative ne sont pas de simples rites figés dans le passé : elles constituent une véritable discipline de l\'âme qui apprend à l\'être humain à se détacher du tumulte extérieur pour retrouver la clarté du jugement.</p><p><strong>Trois apports majeurs des traditions spirituelles à la réflexion contemporaine</strong></p><p>Dans un monde confronté à des choix inédits — qu\'il s\'agisse de bioéthique, d\'intelligence artificielle ou de crise écologique — le patrimoine moral des religions nourrit une réflexion indispensable :</p><ol><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Le sens de la responsabilité et du dépôt :</strong> la notion selon laquelle l\'être humain n\'est pas propriétaire absolu de la Terre mais dépositaire responsable incite à une gestion éthique des ressources naturelles et à la solidarité envers les générations futures.</li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>La centralité de la fraternité et de la justice :</strong> l\'attention portée au vulnérable, le partage équitable et le respect de la dignité intrinsèque de chaque personne rappellent que le progrès matériel n\'a de valeur que s\'il élève l\'humain.</li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>L\'humilité intellectuelle :</strong> reconnaître que la connaissance humaine demeure limitée encourage une posture d\'écoute, de dialogue apaisé et d\'ouverture envers autrui.</li></ol><blockquote>« La technique répond à la question du comment faire ; seule une conscience éthique et spirituelle éclairée permet de répondre à la question fondamentale du pourquoi. »</blockquote><p><strong>Le dialogue comme vecteur de paix sociale</strong></p><p>À travers l\'histoire des civilisations, notamment autour de la Méditerranée, les périodes les plus fécondes sur le plan intellectuel et artistique ont été celles où la foi éclairée par la raison a favorisé la traduction, la transmission du savoir et le respect mutuel. Cultiver cette profondeur intérieure permet aujourd\'hui d\'habiter le monde moderne avec discernement, sérénité et bienveillance.</p>','https://images.unsplash.com/photo-1558857636-17cd130134fd?auto=format&fit=crop&w=1200&q=80](https://images.unsplash.com/photo-1558857636-17cd130134fd?auto=format&fit=crop&w=1200&q=80)',1,'Religion','published','2026-11-29 17:21:55','2026-11-29 17:27:36'),(7,2,'Apprendre à apprendre à l\'ère numérique : les méthodes cognitives qui transforment la réussite universitaire','apprendre-a-apprendre-a-lere-numerique-les-methodes-cognitives-qui-transforment-la-reussite-universitaire','Relire passivement ses cours reste la méthode la plus répandue chez les étudiants, mais aussi l\'une des moins efficaces selon les neurosciences. Répétition espacée, rappel actif et gestion de l\'attention : tour d\'horizon des stratégies validées par la recherche pour mémoriser durablement.','<p>À l\'approche des examens, la scène est universelle : des milliers d\'étudiants passent des heures à relire leurs notes, à surligner des pages entières de manuels et à recopier des fiches de synthèse. Pourtant, les travaux menés depuis plusieurs décennies en psychologie cognitive et en neurosciences démontrent que ce sentiment de familiarité procuré par la relecture passive est trompeur. Reconnaître une information sous ses yeux ne signifie nullement être capable de la restituer seul face à une copie blanche ou dans une situation complexe.</p><p><strong>Le rappel actif : l\'effort qui consolide la mémoire</strong></p><p>La mémoire humaine ne fonctionne pas comme un disque dur sur lequel on copie un fichier, mais comme un muscle qui se renforce lorsqu\'on le sollicite. Le principe du <strong>rappel actif</strong> (<em>Active Recall</em>) consiste à fermer son cours et à s\'obliger à extraire l\'information de sa mémoire : résoudre un exercice sans regarder la correction, rédiger de mémoire le plan d\'un chapitre ou répondre à des questions d\'auto-évaluation.</p><p>Cet effort cognitif, même lorsqu\'il s\'accompagne d\'erreurs initiales, envoie au cerveau un signal fort indiquant que cette connaissance est vitale, ce qui consolide durablement les connexions neuronales.</p><p><strong>Trois piliers pratiques pour structurer ses révisions</strong></p><p>Pour transformer radicalement l\'efficacité de son travail personnel sans allonger ses journées d\'étude, trois techniques complémentaires se distinguent par leur robustesse scientifique :</p><ol><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>La répétition espacée :</strong> décrite dès le XIXe siècle par la courbe de l\'oubli d\'Hermann Ebbinghaus, la mémoire décline rapidement si une notion n\'est pas réactivée. Réviser un concept à intervalles croissants (après 24 heures, 3 jours, 7 jours, puis 21 jours) ancre durablement le savoir dans la mémoire à long terme.</li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>La technique de Feynman :</strong> expliquer une notion complexe avec des mots simples, comme si on l\'enseignait à un débutant, révèle immédiatement les zones d\'ombre et les approximations que le jargon technique masquait.</li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>La protection de l\'attention profonde :</strong> chaque interruption liée à une notification de téléphone fragmente la mémoire de travail et impose plusieurs minutes de reconcentration. Travailler par blocs ininterrompus de 45 à 60 minutes, téléphone hors de portée, multiplie la qualité de l\'assimilation.</li></ol><blockquote>« Ce n\'est pas le nombre d\'heures passées assis devant un bureau qui détermine la maîtrise d\'une discipline, mais l\'intensité avec laquelle le cerveau est mis au défi de reconstruire et d\'appliquer ce qu\'il a compris. »</blockquote><p>Adopter ces habitudes dès le début du semestre permet non seulement d\'aborder les évaluations avec sérénité, mais surtout de bâtir des compétences analytiques solides qui serviront tout au long de la vie professionnelle.</p>','https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=1200&q=80](https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=1200&q=80)',1,'Études','published','2026-11-29 17:22:43','2026-11-29 17:29:59'),(8,2,'Médecine de précision et thérapies ciblées : vers un traitement sur mesure pour chaque patient','medecine-de-precision-et-therapies-ciblees-vers-un-traitement-sur-mesure-pour-chaque-patient','Grâce aux progrès fulgurants du séquençage génomique et des biomarqueurs moléculaires, la médecine moderne abandonne progressivement l\'approche uniforme. Décryptage d\'une révolution clinique qui adapte chaque protocole thérapeutique au profil biologique unique du patient.','<p>Pendant longtemps, la pratique médicale s\'est appuyée sur un modèle statistique : un même diagnostic entraînait généralement la prescription d\'un même traitement standardisé, établi à partir de moyennes observées sur de larges populations. Si cette approche a permis des avancées majeures au XXe siècle, les cliniciens savent depuis longtemps que deux patients atteints d\'une pathologie apparemment identique peuvent réagir de façon radicalement opposée à une même molécule. La médecine de précision ambitionne précisément de combler ce fossé en plaçant la singularité biologique de chaque individu au cœur de la décision clinique.</p><p><strong>Lire la signature moléculaire de la maladie</strong></p><p>Le tournant décisif de cette discipline tient à la chute spectaculaire du coût et du temps nécessaires au séquençage de l\'ADN. Ce qui exigeait autrefois des années de travail international s\'effectue désormais en quelques heures dans un laboratoire hospitalier. En analysant le génome d\'un patient ou l\'empreinte génétique d\'une tumeur, les médecins identifient les mutations précises responsables du dérèglement cellulaire.</p><p>Cette cartographie moléculaire transforme la prise en charge selon trois axes majeurs :</p><ol><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Le diagnostic précoce et stratifié :</strong> deux maladies regroupées sous un même nom clinique peuvent désormais être distinguées en sous-types moléculaires très précis, orientant d\'emblée le médecin vers la stratégie la plus adaptée.</li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Les thérapies ciblées :</strong> plutôt que d\'attaquer indifféremment les cellules saines et malades, les nouvelles molécules bloquent spécifiquement la protéine ou le récepteur altéré, augmentant l\'efficacité tout en réduisant la toxicité.</li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>La pharmacogénomique :</strong> l\'étude des variations génétiques individuelles permet d\'anticiper la vitesse à laquelle un organisme métabolise un médicament, afin d\'ajuster la posologie exacte et d\'éviter les effets indésirables graves.</li></ol><blockquote>« Nous passons d\'une médecine réactive, qui traite les symptômes une fois la maladie installée, à une médecine prédictive et personnalisée capable d\'intervenir au bon moment avec la bonne dose. »</blockquote><p><strong>Les défis de l\'équité et de l\'intégration clinique</strong></p><p>Si les résultats en oncologie, en cardiologie et dans le traitement des maladies rares sont déjà remarquables, le défi des prochaines années consiste à démocratiser ces outils au-delà des grands centres hospitaliers universitaires. Former les praticiens à l\'interprétation des données génomiques, sécuriser les informations médicales sensibles et garantir un accès équitable aux thérapies innovantes demeurent les conditions essentielles pour que cette révolution bénéficie à l\'ensemble des patients.</p>','https://images.unsplash.com/photo-1582719366768-de4481b828ce?auto=format&fit=crop&w=1200&q=80](https://images.unsplash.com/photo-1582719366768-de4481b828ce?auto=format&fit=crop&w=1200&q=80)',1,'Médecine','published','2026-11-29 17:23:25','2026-11-29 17:30:55'),(9,5,'Architectures cloud-native et conteneurisation : comment les systèmes distribués ont transformé le génie logiciel','architectures-cloud-native-et-conteneurisation-comment-les-systemes-distribues-ont-transforme-le-genie-logiciel','De l\'ère des serveurs monolithiques aux microservices orchestrés à l\'échelle mondiale, l\'ingénierie logicielle a connu une mutation profonde. Retour sur les principes d\'isolation, de résilience et d\'automatisation qui soutiennent le web moderne.','<p>Il y a encore une quinzaine d\'années, déployer une application web d\'envergure relevait souvent d\'une opération périlleuse. Les équipes de développement livraient un bloc de code unique — un monolithe — que les administrateurs système installaient manuellement sur des serveurs physiques configurés au cas par cas. La moindre différence de version entre l\'environnement du développeur et celui de production suffisait à provoquer des pannes critiques. L\'avènement de la conteneurisation et des architectures <em>cloud-native</em> a profondément redéfini la manière de concevoir, tester et exploiter les logiciels.</p><p><strong>La conteneurisation : empaqueter l\'application et son environnement</strong></p><p>La généralisation des conteneurs logiciels a résolu l\'un des problèmes les plus anciens de l\'informatique : garantir qu\'un programme s\'exécute exactement de la même manière sur n\'importe quelle machine. Contrairement aux machines virtuelles traditionnelles qui embarquent un système d\'exploitation complet et consomment d\'importantes ressources, un conteneur partage le noyau du système hôte tout en isolant l\'application, ses bibliothèques et ses dépendances dans une image légère et immuable.</p><p>Cette approche transforme chaque livraison logicielle en un artefact standardisé, reproductible en quelques secondes aussi bien sur le poste d\'un ingénieur que sur un cluster hébergé à l\'autre bout du monde.</p><p><strong>Les piliers d\'une architecture résiliente moderne</strong></p><p>Au-delà de l\'empaquetage, concevoir un système distribué robuste implique d\'adopter de nouveaux réflexes d\'ingénierie :</p><ol><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Le découplage par services :</strong> séparer l\'authentification, le traitement des paiements, la recherche ou la gestion des médias permet de faire évoluer chaque brique indépendamment sans bloquer l\'ensemble de la plateforme.</li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>L\'intégration et le déploiement continus (CI/CD) :</strong> chaque modification poussée sur le gestionnaire de versions déclenche automatiquement une batterie de tests unitaires, d\'analyses de sécurité et un déploiement progressif sans interruption de service.</li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>L\'observabilité de bout en bout :</strong> face à des dizaines de services qui communiquent entre eux, la collecte centralisée des journaux (<em>logs</em>), des métriques de performance et des traces distribuées devient indispensable pour diagnostiquer un ralentissement en quelques instants.</li></ol><blockquote>« Dans un système distribué moderne, la question n\'est plus de savoir si un composant va tomber en panne, mais comment l\'architecture va absorber cette défaillance de manière totalement invisible pour l\'utilisateur final. »</blockquote><p><strong>La sécurité intégrée dès la conception</strong></p><p>Cette évolution s\'accompagne d\'une approche <em>Zero Trust</em> : aucun service n\'est considéré comme fiable par défaut, même au sein d\'un réseau privé. Chiffrement systématique des communications internes, gestion stricte des secrets par variables d\'environnement et principe du moindre privilège constituent aujourd\'hui le socle incontournable de tout logiciel professionnel.</p>','https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1200&q=80](https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1200&q=80)',1,'Informatique','published','2026-11-29 17:24:38','2026-11-29 17:32:33'),(10,5,'Au-delà des modèles géants : pourquoi l\'intelligence artificielle frugale et spécialisée s\'impose en entreprise','au-dela-des-modeles-geants-pourquoi-lintelligence-artificielle-frugale-et-specialisee-simpose-en-entreprise','Face aux coûts énergétiques et financiers des modèles de langage généralistes, une nouvelle vague technologique émerge : les petits modèles spécialisés (SLM) et l\'IA embarquée. Analyse d\'un virage stratégique qui privilégie la précision, la souveraineté des données et la sobriété.','<p>L\'enthousiasme suscité par les grands modèles de langage comptant des centaines de milliards de paramètres a longtemps laissé croire que la course à l\'intelligence artificielle se résumait à une seule règle : toujours plus grand, toujours plus puissant. Pourtant, sur le terrain des déploiements professionnels, les directions techniques et les chercheurs opèrent aujourd\'hui un virage pragmatique vers des architectures beaucoup plus compactes, ciblées et maîtrisables.</p><p><strong>Les limites opérationnelles du « tout-généraliste »</strong></p><p>Utiliser un modèle généraliste massif pour classifier des documents juridiques, détecter des anomalies financières ou assister un technicien de maintenance revient souvent à mobiliser une centrale électrique pour alimenter une simple lampe de bureau. Cette approche engendre trois freins majeurs :</p><ol><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Une latence et des coûts d\'inférence élevés :</strong> chaque requête sollicite des grappes de processeurs graphiques coûteux, rendant le passage à l\'échelle difficilement rentable sur des millions d\'opérations quotidiennes.</li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Des risques liés à la confidentialité :</strong> envoyer des données médicales, bancaires ou industrielles vers des API externes soulève des enjeux réglementaires critiques en matière de protection des données.</li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Une imprévisibilité persistante :</strong> plus un modèle est vaste et polyvalent, plus il devient complexe d\'auditer ses réponses et de garantir l\'absence d\'hallucinations sur un domaine métier pointu.</li></ol><p><strong>L\'essor des Small Language Models (SLM) et de l\'architecture RAG</strong></p><p>Les modèles spécialisés, dotés de 3 à 14 milliards de paramètres et entraînés sur des corpus rigoureusement filtrés, démontrent qu\'une architecture compacte peut égaler, voire surpasser, les géants généralistes sur des tâches précises. Associés à la génération augmentée par récupération (<em>Retrieval-Augmented Generation</em> ou RAG), ces modèles ne s\'appuient plus uniquement sur leur mémoire interne : ils interrogent en temps réel une base documentaire vérifiée de l\'entreprise et citent leurs sources avec exactitude.</p><blockquote>« L\'avenir de l\'intelligence artificielle utile ne réside pas dans un cerveau unique qui sait un peu tout, mais dans un réseau de modèles agiles, auditables et capables de tourner localement au plus près des données. »</blockquote><p><strong>Vers une IA embarquée et souveraine</strong></p><p>Grâce aux techniques de quantification avancées, il est désormais possible d\'exécuter des assistants intelligents performants directement sur un ordinateur portable professionnel ou un serveur local, sans connexion permanente au cloud. Cette démocratisation ouvre la voie à une IA plus sobre sur le plan énergétique, plus rapide à l\'exécution et pleinement contrôlée par ses utilisateurs.</p>','https://plus.unsplash.com/premium_photo-1683121710572-7723bd2e235d?q=80&w=1332&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',2,'IA','published','2026-11-29 17:25:08','2026-11-29 17:54:36'),(11,5,'La révolution des semi-conducteurs en carbure de silicium : le moteur invisible de la transition énergétique','la-revolution-des-semi-conducteurs-en-carbure-de-silicium-le-moteur-invisible-de-la-transition-energetique','Longtemps cantonnée aux laboratoires de recherche, l\'électronique de puissance à large bande interdite redéfinit aujourd\'hui les standards de l\'industrie. Des véhicules électriques aux réseaux solaires intelligents, le carbure de silicium (SiC) repousse les limites physiques du silicium traditionnel.','<p>Pendant plus d\'un demi-siècle, le silicium pur a régné sans partage sur l\'industrie mondiale des composants électroniques. Pourtant, face aux exigences croissantes de l\'électrification des transports, des énergies renouvelables et des centres de données haute densité, ce matériau historique atteint désormais ses limites thermiques et électriques. C\'est dans ce contexte que les semi-conducteurs dits « à large bande interdite » (<em>Wide Bandgap</em>), menés par le carbure de silicium (SiC) et le nitrure de gallium (GaN), s\'imposent comme la nouvelle colonne vertébrale de l\'électronique moderne.</p><p><strong>Pourquoi le silicium traditionnel ne suffit plus</strong></p><p>Dans tout système électrique moderne, la conversion de l\'énergie — transformer le courant continu d\'une batterie en courant alternatif pour un moteur, ou adapter la tension d\'un panneau photovoltaïque au réseau — s\'accompagne inévitablement de pertes sous forme de chaleur. Avec le silicium classique, augmenter la tension ou la fréquence de commutation entraîne une dissipation thermique difficile à maîtriser, obligeant les ingénieurs à intégrer des systèmes de refroidissement lourds, volumineux et coûteux.</p><p>Le carbure de silicium change radicalement cette équation physique grâce à trois propriétés fondamentales :</p><ol><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Une tenue en tension dix fois supérieure :</strong> les composants SiC supportent des champs électriques beaucoup plus intenses tout en restant nettement plus fins, ce qui réduit considérablement leur résistance interne.</li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Une conductivité thermique trois fois plus élevée :</strong> la chaleur est évacuée beaucoup plus rapidement hors de la puce, permettant un fonctionnement stable à des températures dépassant 200 °C.</li><li data-list=\"ordered\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Des fréquences de commutation ultra-rapides :</strong> les convertisseurs peuvent fonctionner à des fréquences bien plus hautes, réduisant drastiquement la taille des bobines et des condensateurs environnants.</li></ol><blockquote>« Passer du silicium au carbure de silicium dans un onduleur de traction, c\'est gagner immédiatement entre 5 % et 8 % d\'autonomie sur un véhicule électrique, tout en divisant par deux l\'encombrement du système de refroidissement. »</blockquote><p><strong>Des applications concrètes de la mobilité aux réseaux intelligents</strong></p><p>L\'adoption massive de l\'architecture 800 volts dans l\'automobile électrique repose directement sur la maturité des transistors MOSFET en carbure de silicium. Grâce à eux, le temps de recharge rapide chute sous la barre des vingt minutes tout en limitant l\'échauffement des câbles. Mais l\'impact dépasse largement le secteur automobile : dans les parcs solaires et éoliens, les onduleurs équipés de composants SiC améliorent le rendement global de conversion, rendant chaque mégawatthe produit plus rentable et plus stable pour le réseau électrique.</p><p>À mesure que les coûts de fabrication des plaquettes de carbure de silicium diminuent grâce au passage aux substrats de 200 millimètres, cette technologie quitte le segment haut de gamme pour devenir le standard de toute l\'électronique de puissance de demain.</p>','https://images.unsplash.com/photo-1593640408182-31c70c8268f5?auto=format&fit=crop&w=1200&q=80](https://images.unsplash.com/photo-1593640408182-31c70c8268f5?auto=format&fit=crop&w=1200&q=80)',2,'Électronique','published','2026-11-29 17:25:42','2026-11-29 17:31:30'),(12,5,'Souveraineté industrielle et chaînes de valeur régionales : la nouvelle géographie de l\'économie mondiale','souverainete-industrielle-et-chaines-de-valeur-regionales-la-nouvelle-geographie-de-leconomie-mondiale','Après des décennies de mondialisation fondée uniquement sur la réduction des coûts, les États et les entreprises réorganisent leurs chaînes d\'approvisionnement autour de la résilience et de la proximité. Analyse d\'une recomposition économique majeure où l\'innovation locale devient un levier stratégique.','<p>Pendant trente ans, l\'organisation de l\'économie mondiale a obéi à une logique implacable d\'optimisation financière : produire chaque composant là où la main-d\'œuvre était la moins chère et fonctionner en flux tendu avec des stocks réduits au strict minimum. Si ce modèle a favorisé une baisse prolongée des prix des biens manufacturés, les crises sanitaires, logistiques et géopolitiques des dernières années en ont révélé la fragilité structurelle. Une rupture sur un seul maillon portuaire ou sur une usine de composants suffit désormais à paralyser des filières entières à l\'échelle continentale.</p><p><strong>Du « juste-à-temps » au « juste-au-cas-où »</strong></p><p>Face à ces vulnérabilités, les grands groupes industriels et les décideurs publics opèrent un rééquilibrage stratégique majeur. L\'efficacité économique ne se mesure plus uniquement au coût unitaire immédiat, mais à la continuité d\'approvisionnement et à la maîtrise technologique.</p><p>Cette mutation se traduit par trois dynamiques structurantes :</p><ol><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>La régionalisation des chaînes de production (<em>Nearshoring</em>) :</strong> les entreprises rapprochent leurs sites d\'assemblage et leurs sous-traitants des marchés finaux afin de réduire les délais maritimes, l\'empreinte carbone et l\'exposition aux aléas douaniers.</li><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>La montée en gamme technologique des pôles émergents :</strong> des pays comme le Maroc dans l\'automobile, l\'aéronautique et les énergies propres ne sont plus de simples plateformes d\'exécution, mais des écosystèmes complets intégrant recherche, ingénierie et exportation à haute valeur ajoutée.</li><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>L\'investissement massif dans le capital humain et numérique :</strong> la compétitivité d\'un territoire repose désormais sur la qualité de ses formations d\'ingénieurs, la fiabilité de ses infrastructures énergétiques vertes et la densité de son tissu de startups technologiques.</li></ol><blockquote>« La résilience n\'est plus perçue comme un surcoût comptable, mais comme la première assurance-vie industrielle d\'une entreprise face à un environnement mondial incertain. »</blockquote><p><strong>L\'opportunité de l\'économie de la connaissance</strong></p><p>Pour les entrepreneurs, les développeurs et les jeunes diplômés, cette recomposition ouvre des perspectives inédites : la numérisation des PME, l\'automatisation intelligente et le développement de solutions logicielles adaptées aux réalités locales deviennent des moteurs essentiels de création de valeur et d\'autonomie économique.</p>','https://images.unsplash.com/photo-1548566862-2c9b1fed780a?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',0,'Économie','published','2026-11-29 17:43:45','2026-11-29 17:43:45');
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `author_user`
--

DROP TABLE IF EXISTS `author_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `author_user` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `follower_id` bigint unsigned NOT NULL,
  `author_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `author_user_follower_id_author_id_unique` (`follower_id`,`author_id`),
  KEY `author_user_author_id_foreign` (`author_id`),
  CONSTRAINT `author_user_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `author_user_follower_id_foreign` FOREIGN KEY (`follower_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `author_user`
--

LOCK TABLES `author_user` WRITE;
/*!40000 ALTER TABLE `author_user` DISABLE KEYS */;
/*!40000 ALTER TABLE `author_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('lepoque-cache-1b6453892473a467d07372d45eb05abc2031647a','i:1;',1795968031),('lepoque-cache-1b6453892473a467d07372d45eb05abc2031647a:timer','i:1795968031;',1795968031),('lepoque-cache-356a192b7913b04c54574d18c28d46e6395428ab','i:6;',1795976423),('lepoque-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer','i:1795976423;',1795976423),('lepoque-cache-77de68daecd823babbb58edb1c8e14d7106e83bb','i:3;',1795966626),('lepoque-cache-77de68daecd823babbb58edb1c8e14d7106e83bb:timer','i:1795966625;',1795966625),('lepoque-cache-ac3478d69a3c81fa62e60f5c3696165a4e5e6ac4','i:12;',1795976678),('lepoque-cache-ac3478d69a3c81fa62e60f5c3696165a4e5e6ac4:timer','i:1795976678;',1795976678),('lepoque-cache-categories.with_counts','O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:12:{i:0;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:6:{s:2:\"id\";i:1;s:4:\"name\";s:7:\"Culture\";s:4:\"slug\";s:7:\"culture\";s:10:\"created_at\";s:19:\"2026-11-29 13:45:43\";s:10:\"updated_at\";s:19:\"2026-11-29 13:45:43\";s:14:\"articles_count\";i:1;}s:11:\"\0*\0original\";a:6:{s:2:\"id\";i:1;s:4:\"name\";s:7:\"Culture\";s:4:\"slug\";s:7:\"culture\";s:10:\"created_at\";s:19:\"2026-11-29 13:45:43\";s:10:\"updated_at\";s:19:\"2026-11-29 13:45:43\";s:14:\"articles_count\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:6:{s:2:\"id\";i:2;s:4:\"name\";s:4:\"Mode\";s:4:\"slug\";s:4:\"mode\";s:10:\"created_at\";s:19:\"2026-11-29 13:45:43\";s:10:\"updated_at\";s:19:\"2026-11-29 13:45:43\";s:14:\"articles_count\";i:0;}s:11:\"\0*\0original\";a:6:{s:2:\"id\";i:2;s:4:\"name\";s:4:\"Mode\";s:4:\"slug\";s:4:\"mode\";s:10:\"created_at\";s:19:\"2026-11-29 13:45:43\";s:10:\"updated_at\";s:19:\"2026-11-29 13:45:43\";s:14:\"articles_count\";i:0;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:6:{s:2:\"id\";i:3;s:4:\"name\";s:3:\"Art\";s:4:\"slug\";s:3:\"art\";s:10:\"created_at\";s:19:\"2026-11-29 13:45:43\";s:10:\"updated_at\";s:19:\"2026-11-29 13:45:43\";s:14:\"articles_count\";i:1;}s:11:\"\0*\0original\";a:6:{s:2:\"id\";i:3;s:4:\"name\";s:3:\"Art\";s:4:\"slug\";s:3:\"art\";s:10:\"created_at\";s:19:\"2026-11-29 13:45:43\";s:10:\"updated_at\";s:19:\"2026-11-29 13:45:43\";s:14:\"articles_count\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:6:{s:2:\"id\";i:4;s:4:\"name\";s:12:\"Style de vie\";s:4:\"slug\";s:12:\"style-de-vie\";s:10:\"created_at\";s:19:\"2026-11-29 13:45:43\";s:10:\"updated_at\";s:19:\"2026-11-29 13:45:43\";s:14:\"articles_count\";i:1;}s:11:\"\0*\0original\";a:6:{s:2:\"id\";i:4;s:4:\"name\";s:12:\"Style de vie\";s:4:\"slug\";s:12:\"style-de-vie\";s:10:\"created_at\";s:19:\"2026-11-29 13:45:43\";s:10:\"updated_at\";s:19:\"2026-11-29 13:45:43\";s:14:\"articles_count\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:4;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:6:{s:2:\"id\";i:6;s:4:\"name\";s:13:\"Électronique\";s:4:\"slug\";s:12:\"electronique\";s:10:\"created_at\";s:19:\"2026-11-29 17:18:01\";s:10:\"updated_at\";s:19:\"2026-11-29 17:18:01\";s:14:\"articles_count\";i:1;}s:11:\"\0*\0original\";a:6:{s:2:\"id\";i:6;s:4:\"name\";s:13:\"Électronique\";s:4:\"slug\";s:12:\"electronique\";s:10:\"created_at\";s:19:\"2026-11-29 17:18:01\";s:10:\"updated_at\";s:19:\"2026-11-29 17:18:01\";s:14:\"articles_count\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:5;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:6:{s:2:\"id\";i:7;s:4:\"name\";s:2:\"IA\";s:4:\"slug\";s:2:\"ia\";s:10:\"created_at\";s:19:\"2026-11-29 17:18:10\";s:10:\"updated_at\";s:19:\"2026-11-29 17:18:10\";s:14:\"articles_count\";i:1;}s:11:\"\0*\0original\";a:6:{s:2:\"id\";i:7;s:4:\"name\";s:2:\"IA\";s:4:\"slug\";s:2:\"ia\";s:10:\"created_at\";s:19:\"2026-11-29 17:18:10\";s:10:\"updated_at\";s:19:\"2026-11-29 17:18:10\";s:14:\"articles_count\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:6;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:6:{s:2:\"id\";i:8;s:4:\"name\";s:12:\"Informatique\";s:4:\"slug\";s:12:\"informatique\";s:10:\"created_at\";s:19:\"2026-11-29 17:18:23\";s:10:\"updated_at\";s:19:\"2026-11-29 17:18:23\";s:14:\"articles_count\";i:1;}s:11:\"\0*\0original\";a:6:{s:2:\"id\";i:8;s:4:\"name\";s:12:\"Informatique\";s:4:\"slug\";s:12:\"informatique\";s:10:\"created_at\";s:19:\"2026-11-29 17:18:23\";s:10:\"updated_at\";s:19:\"2026-11-29 17:18:23\";s:14:\"articles_count\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:7;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:6:{s:2:\"id\";i:9;s:4:\"name\";s:9:\"Médecine\";s:4:\"slug\";s:8:\"medecine\";s:10:\"created_at\";s:19:\"2026-11-29 17:18:33\";s:10:\"updated_at\";s:19:\"2026-11-29 17:18:33\";s:14:\"articles_count\";i:1;}s:11:\"\0*\0original\";a:6:{s:2:\"id\";i:9;s:4:\"name\";s:9:\"Médecine\";s:4:\"slug\";s:8:\"medecine\";s:10:\"created_at\";s:19:\"2026-11-29 17:18:33\";s:10:\"updated_at\";s:19:\"2026-11-29 17:18:33\";s:14:\"articles_count\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:8;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:6:{s:2:\"id\";i:10;s:4:\"name\";s:7:\"Études\";s:4:\"slug\";s:6:\"etudes\";s:10:\"created_at\";s:19:\"2026-11-29 17:18:41\";s:10:\"updated_at\";s:19:\"2026-11-29 17:18:41\";s:14:\"articles_count\";i:1;}s:11:\"\0*\0original\";a:6:{s:2:\"id\";i:10;s:4:\"name\";s:7:\"Études\";s:4:\"slug\";s:6:\"etudes\";s:10:\"created_at\";s:19:\"2026-11-29 17:18:41\";s:10:\"updated_at\";s:19:\"2026-11-29 17:18:41\";s:14:\"articles_count\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:9;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:6:{s:2:\"id\";i:11;s:4:\"name\";s:8:\"Religion\";s:4:\"slug\";s:8:\"religion\";s:10:\"created_at\";s:19:\"2026-11-29 17:18:53\";s:10:\"updated_at\";s:19:\"2026-11-29 17:18:53\";s:14:\"articles_count\";i:1;}s:11:\"\0*\0original\";a:6:{s:2:\"id\";i:11;s:4:\"name\";s:8:\"Religion\";s:4:\"slug\";s:8:\"religion\";s:10:\"created_at\";s:19:\"2026-11-29 17:18:53\";s:10:\"updated_at\";s:19:\"2026-11-29 17:18:53\";s:14:\"articles_count\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:10;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:6:{s:2:\"id\";i:12;s:4:\"name\";s:7:\"Science\";s:4:\"slug\";s:7:\"science\";s:10:\"created_at\";s:19:\"2026-11-29 17:19:02\";s:10:\"updated_at\";s:19:\"2026-11-29 17:19:02\";s:14:\"articles_count\";i:1;}s:11:\"\0*\0original\";a:6:{s:2:\"id\";i:12;s:4:\"name\";s:7:\"Science\";s:4:\"slug\";s:7:\"science\";s:10:\"created_at\";s:19:\"2026-11-29 17:19:02\";s:10:\"updated_at\";s:19:\"2026-11-29 17:19:02\";s:14:\"articles_count\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:11;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:6:{s:2:\"id\";i:13;s:4:\"name\";s:9:\"Économie\";s:4:\"slug\";s:8:\"economie\";s:10:\"created_at\";s:19:\"2026-11-29 17:19:09\";s:10:\"updated_at\";s:19:\"2026-11-29 17:19:09\";s:14:\"articles_count\";i:1;}s:11:\"\0*\0original\";a:6:{s:2:\"id\";i:13;s:4:\"name\";s:9:\"Économie\";s:4:\"slug\";s:8:\"economie\";s:10:\"created_at\";s:19:\"2026-11-29 17:19:09\";s:10:\"updated_at\";s:19:\"2026-11-29 17:19:09\";s:14:\"articles_count\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}',1795979403),('lepoque-cache-da4b9237bacccdf19c0760cab7aec4a8359010b0','i:4;',1795976563),('lepoque-cache-da4b9237bacccdf19c0760cab7aec4a8359010b0:timer','i:1795976563;',1795976563),('lepoque-cache-quackwquack@gmail.com|127.0.0.1','i:1;',1795962994),('lepoque-cache-quackwquack@gmail.com|127.0.0.1:timer','i:1795962993;',1795962993),('lepoque-cache-setting.contact_email','s:18:\"contact@lepoque.ma\";',2111332477),('lepoque-cache-setting.favicon_path','N;',2111334890),('lepoque-cache-setting.footer_text','s:42:\"© 2026 L\'Époque. Tous droits réservés.\";',2111322213),('lepoque-cache-setting.logo_path','N;',2111334871),('lepoque-cache-setting.primary_color','s:7:\"#b45309\";',2111322203),('lepoque-cache-setting.site_name','s:9:\"L\'Époque\";',2111322203),('lepoque-cache-setting.site_subtitle','s:44:\"Votre dose quotidienne de culture française\";',2111322212),('lepoque-cache-setting.site_tagline','s:27:\"Art, Culture & Style de vie\";',2111322211),('lepoque-cache-settings.all','a:6:{s:9:\"site_name\";s:9:\"L\'Époque\";s:12:\"site_tagline\";s:27:\"Art, Culture & Style de vie\";s:13:\"site_subtitle\";s:44:\"Votre dose quotidienne de culture française\";s:11:\"footer_text\";s:42:\"© 2026 L\'Époque. Tous droits réservés.\";s:13:\"contact_email\";s:18:\"contact@lepoque.ma\";s:13:\"primary_color\";s:7:\"#b45309\";}',1796062203);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_name_unique` (`name`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Culture','culture','2026-11-29 13:45:43','2026-11-29 13:45:43'),(2,'Mode','mode','2026-11-29 13:45:43','2026-11-29 13:45:43'),(3,'Art','art','2026-11-29 13:45:43','2026-11-29 13:45:43'),(4,'Style de vie','style-de-vie','2026-11-29 13:45:43','2026-11-29 13:45:43'),(6,'Électronique','electronique','2026-11-29 17:18:01','2026-11-29 17:18:01'),(7,'IA','ia','2026-11-29 17:18:10','2026-11-29 17:18:10'),(8,'Informatique','informatique','2026-11-29 17:18:23','2026-11-29 17:18:23'),(9,'Médecine','medecine','2026-11-29 17:18:33','2026-11-29 17:18:33'),(10,'Études','etudes','2026-11-29 17:18:41','2026-11-29 17:18:41'),(11,'Religion','religion','2026-11-29 17:18:53','2026-11-29 17:18:53'),(12,'Science','science','2026-11-29 17:19:02','2026-11-29 17:19:02'),(13,'Économie','economie','2026-11-29 17:19:09','2026-11-29 17:19:09');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `article_id` bigint unsigned NOT NULL,
  `contenu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `comments_user_id_foreign` (`user_id`),
  KEY `comments_article_created_at_idx` (`article_id`,`created_at`),
  CONSTRAINT `comments_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comments`
--

LOCK TABLES `comments` WRITE;
/*!40000 ALTER TABLE `comments` DISABLE KEYS */;
INSERT INTO `comments` VALUES (3,4,1,'Un magnifique hommage à notre patrimoine et à la richesse de nos médinas. Bravo pour cette belle initiative ! 👏✨','2026-11-29 15:00:31','2026-11-29 15:00:31');
/*!40000 ALTER TABLE `comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_06_08_230444_create_articles_table',1),(5,'2026_11_27_111036_add_user_id_to_articles_table',1),(6,'2026_11_27_114616_add_indexes_to_articles_table',1),(7,'2026_11_27_144630_create_comments_table',1),(8,'2026_11_27_144648_create_article_user_table',1),(9,'2026_11_27_144702_add_bio_to_users_table',1),(10,'2026_11_27_151626_add_views_to_articles_table',1),(11,'2026_11_27_161738_add_status_to_articles_table',1),(12,'2026_11_27_162906_add_slug_to_articles_table',1),(13,'2026_11_27_164651_create_author_user_table',1),(14,'2026_11_29_000001_create_settings_table',1),(15,'2026_11_29_001024_create_categories_table',1),(16,'2026_11_30_000001_add_performance_indexes',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'site_name','L\'Époque','2026-11-29 14:12:13','2026-11-29 14:12:13'),(2,'site_tagline','Art, Culture & Style de vie','2026-11-29 14:12:13','2026-11-29 14:12:13'),(3,'site_subtitle','Votre dose quotidienne de culture française','2026-11-29 14:12:14','2026-11-29 14:12:14'),(4,'footer_text','© 2026 L\'Époque. Tous droits réservés.','2026-11-29 14:12:14','2026-11-29 14:12:14'),(5,'contact_email','contact@lepoque.ma','2026-11-29 14:12:15','2026-11-29 14:12:15'),(6,'primary_color','#b45309','2026-11-29 14:12:15','2026-11-29 14:12:15');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `bio` text COLLATE utf8mb4_unicode_ci,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Taha','taha2026@gmail.com',NULL,'$2y$12$0H3KRfsSzMsJEC8ikIp6FOCzcfow8qtpnm2OHtRPgTy3x80lbedka','admin','Fondateur, architecte numérique et rédacteur en chef de L\'Époque, Taha allie sa maîtrise du développement web à une passion pour le cinéma indépendant, le street art et la culture. Il pilote la direction éditoriale et technique du magazine afin d\'offrir chaque jour un espace de lecture moderne, exigeant et ouvert aux créateurs.',NULL,'2026-11-29 14:07:01','2026-11-29 14:26:42'),(2,'Amina','amina1@gmail.com',NULL,'$2y$12$xIr21vG3Ssyf2wINqhiVvu2/ylOybemMB1lU.xNWmhgZA7Pv.hz5C','user',NULL,NULL,'2026-11-29 14:31:40','2026-11-29 14:31:40'),(3,'tester1','quackwquack@gmail.com',NULL,'$2y$12$Lq1gamyPoqd.O5BCIbQ7xeBTBMF/uR2bV.q7Ubs6zER04wdP.5EvS','user','je suis un testeur',NULL,'2026-11-29 14:36:25','2026-11-29 14:37:07'),(4,'Zineb','idrissizineb41@gmail.com',NULL,'$2y$12$k5bjqz9S2y7eLzQh30CxjO1nZ/dPnGJx/v0127RgXwT.jnmdmChMu','user',NULL,NULL,'2026-11-29 14:57:11','2026-11-29 14:57:11'),(5,'Houssam','houssam1@gmail.com',NULL,'$2y$12$1IIkl/zv4G/f93V2MokoMOffb8ESyRj/aI61seY27wbskDpLKGeBu','user',NULL,NULL,'2026-11-29 17:24:03','2026-11-29 17:24:03');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-29 18:33:25
