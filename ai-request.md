Grâce au template dashboard qui se trouve dans le dossier "public/templates/admin/html" et au schéma des données dans le fichier "database/smartwaysgroup.sql", exécute les tâches suivantes :

1️⃣ Génère les modèles, les contrôleurs et les APIs resources nécessaires (Pour les entités liées à l'IA, crée toujours un sous-dossier "AI"). j'ai installé SCRAMBLE pour voir la documentation des APIs. Il faut noter que :
-> Toutes les colonnes de type JSON doivent envoyer/afficher les donnnées en 2 langues (français et anglais)

2️⃣ Genère un espace ADMIN accessible via "/brdkfy6de4ijz1" (Exemple : "/brdkfy6de4ijz1/role" pour l'URL vers les rôles, "/brdkfy6de4ijz1/user" pour l'URL vers les utilisateurs, etc.) et dépendant des informations sur le document "ESPACE ADMIN.docx" que je t'ai joint. Les données de l'espace ADMIN n'ont pas besoin des APIs pour être gérées (les APIs serviront plus tard pour les applications clientes). Il faut noter que :
-> Toutes les pages sont en français et en anglais (avec un toggle de langue à côté de l'avatar de l'utilisateur en cours (voir le template)) ;

-> Chaque page doit avoir le tableau des données, sauf la page "/notifications" qui doit afficher les textes selon la valeur de la colonne `notifications`.`type` comme suit :
    ->> "post_sent" : "from_user.firstname from_user.lastname" a publier un nouveau post ;
    ->> "reaction_sent" : "from_user.firstname from_user.lastname" a réagi à un ["produit" si `product_id`.`type` = "product". "service" si `product_id`.`type` = "service"] ;
    ->> "product_added" : "from_user.firstname from_user.lastname" a publier un nouveau ["produit" si `product_id`.`type` = "product". "service" si `product_id`.`type` = "service"] ;
    ->> "product_added" : Le nouveau ["produit" si `product_id`.`type` = "product". "service" si `product_id`.`type` = "service"] a été accepté ;
    ->> "product_rejected" : Le nouveau ["produit" si `product_id`.`type` = "product". "service" si `product_id`.`type` = "service"] a été rejeté ;
    ->> "product_ordered" : "from_user.firstname from_user.lastname" a commandé le ["produit" si `product_id`.`type` = "product". "service" si `product_id`.`type` = "service"] "product.product_name" ;
    ->> "stock_empty" : Le stock est terminé pour le produit "product.product_name" ;
    ->> "payment_pending" : Votre transaction est en cours ;
    ->> "payment_successful" : Votre transaction a réussi ;
    ->> "payment_failed" : Votre transaction a échoué.
Et les liens vers chaque notification dépendent des colonnes `notifications`.`product_id`, `notifications`.`post_id` et `notifications`.`payment_id`.

-> Hormis le tableau des données de chaque page, il y a :
    ->> un bouton qui ouvre le modal pour voir les détails d'un donnée (pour chaque donnée il y a une colonne pour afficher 3 icônes (voir, modifier et supprimer)) ;
    ->> un bouton qui ouvre le modal pour ajouter une nouvelle donnée ;
    ->> un bouton qui ouvre un modal pour modifier une donnée.

-> La page des tarifications (lien "/pricing") utilise 2 tables (`pricings` et `pricing_descriptions`) parce que une "pricing" peut avoir une ou plusieurs "pricing_descriptions" ; donc sur le formulaire, il faut ajouter un bouton "+" pour ajouter autant de description pour une seule tarification. Ensuite, pour la colonne `pricings`.`image_url`, tu mets un "input:file" ; et pour la colonne `pricings`.`color`, tu mets un colorpicker qui genère un code couleur CSS qui sera envoyé au serveur (sur toutes les tables où il y a cette colonne, il faut toujours la même procédure d'envoi sur le formulaire).

-> Pour la page des utilisateurs (lien "/user"), il faut mettre, au-dessus du tableau, une liste déroulante des rôles pour afficher les utilisateurs selon le rôle (ou tous les utilisateurs). Pour la colonne `users`.`avatar_url` et `users`.`cover_url`, plutôt que d'un champ, tu mets un système ressemblant à "CropperJS" pour recadrer la photo, voir l'aperçu, et l'envoyer au serveur en même temps que les autres données.

-> Les pages "Produits" et "Services" affichent les données de la même table `products` en tenant compte de la colonne `products`.`type` pour séparer les pages.

-> Pour la page "Posts", plutôt que de mettre un tableau des données, mets plutôt des blocs disposés comme sur un blog ; et au-dessus de ces blocs, tu mets le filtre par type.

Pour conclure :
====
-> Ne pas oublier que les colonnes de type ENUM contiennent des textes en format "minuscule-anglais", mais sur les filtres des pages, tu mets du texte lisible pour l'utilisateur, même si les valeurs auront les valeurs dans la base des données.
-> Hormis les technologies du template ("Bootstrap" principalement), il y a d'autres à utiliser qui sont :
    ->> "Laravel + React" pour manipuler les données côté client et serveur ;
    ->> "Laravel Translatable" pour internationaliser les données en base (colonnes de type JSON).
-> Pour le CSS et JS du template, n'ajoute rien de personnel, sauf quand c'est vraiment nécessaire (dans ce cas tu mets les personnalisations dans le dossier "public/assets/css" et "public/assets/js" là où tu enverras les copies des fichiers qui sont sur le template. Les fichiers qui sont dans "public/templates/admin/assets/..." seront transférés dans le dossiers "public/assets/...").


===================================================================================

Avec le document que je t'ai joint (SmartWays_Group_Positionnement_et_Contenu_Web_2026_FR.docx), tu dois générer l'espace PUBLIC avec le liens du menu comme sur "https://www.storm-procurement.com/" comme le document l'indique (personnaliser la reformulation et l'identité visuelle). Et cet espace PUBLIC prend tout son design sur le template dans le dossier "/public/templates/public".

Et ne pas oublier de transférer les fichiers CSS, JS, etc. de "/public/templates/public" à "/public/assets".

Etant donné que sur le site "https://www.storm-procurement.com/" contient le menu "Services", tu vas appeller le contenu de son menu deroulant depuis la table "products" avec les contenus dont la colonne "type = service".

Le template utilise :
-> le thème "bleu marine" (bouton, lien, etc.), tu vas le changer en rouge du logo "/public/assets/img/logo.png" (N'oublie pas que ça remplace le logo du template).
-> la police "https://fonts.googleapis.com/css2?family=Open+Sans:ital,wdth,wght@0,75..100,300..800;1,75..100,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap, tu vas le changer en "https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap".


Le site doit être en 2 langues comme dans l'espace ADMIN. Et il utilise les technologies du template (uniquement) + Laravel React.
