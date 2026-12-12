<?php

namespace App\Data;

/**
 * Toutes les informations affichées sur le site.
 *
 * Pour modifier un texte du site, c'est ici qu'il faut le faire :
 * pas besoin de toucher aux templates Twig.
 *
 * Astuce : utilise l'apostrophe typographique ’ dans les textes,
 * elle évite les erreurs avec les guillemets simples de PHP.
 */
final class PortfolioData
{
    public static function profil(): array
    {
        return [
            'prenom' => 'Noella Michelle',
            'nom' => 'Kassa',
            'initiales' => 'NK',
            'titre' => 'Étudiante en BUT Réseaux & Télécommunications',
            'annee' => 'RT1 · 1re année · 2026-2027',
            'ecole' => 'IUT de Roanne – Université Jean Monnet',
            'ville' => 'Roanne (42300)',
            'email' => 'noellakassa25@gmail.com',
            'email_univ' => 'noella.michelle.kassa@etu.univ-st-etienne.fr',
            'github' => 'https://github.com/noellamichelle',
            // Laisse vide ('') pour ne pas afficher le numéro sur le site public.
            'telephone' => '',
            'accroche' => 'Étudiante en première année de BUT Réseaux & Télécommunications à l’IUT de Roanne, je découvre les réseaux, les télécoms et l’informatique avec curiosité et rigueur.',
            'presentation' => [
                'Dynamique, autonome et rigoureuse, j’ai commencé mon BUT Réseaux & Télécommunications en septembre 2026 à l’IUT de Roanne, après un baccalauréat scientifique obtenu au Congo.',
                'Mes expériences dans le commerce, la vente et la restauration m’ont appris à garder mon sang-froid lors des pics d’affluence, à respecter strictement les consignes et à travailler en équipe. Ce sont des qualités que je mets aujourd’hui au service de ma formation technique.',
                'Ce site est mon e-portfolio : j’y présente mon parcours et, au fil de l’année, les compétences que je développe en réseaux, en télécommunications et en programmation.',
            ],
            'qualites' => ['Dynamique', 'Autonome', 'Rigoureuse', 'Esprit d’équipe', 'Ponctuelle', 'Gestion du stress'],
        ];
    }

    public static function formations(): array
    {
        return [
            [
                'diplome' => 'BUT Réseaux et Télécommunications',
                'lieu' => 'IUT de Roanne – Université Jean Monnet, Roanne',
                'periode' => 'Sept. 2026 – en cours',
                'en_cours' => true,
            ],
            [
                'diplome' => 'Certificat de vente en pharmacie',
                'lieu' => 'Centre de formation des métiers en pharmacie – Congo',
                'periode' => '2025 – 2026',
                'en_cours' => false,
            ],
            [
                'diplome' => 'Baccalauréat scientifique',
                'lieu' => 'Lycée Saint-Christophe – Congo',
                'periode' => '2024 – 2025',
                'en_cours' => false,
            ],
        ];
    }

    public static function experiences(): array
    {
        return [
            [
                'poste' => 'Employée commerciale polyvalente',
                'entreprise' => 'Franprix – Congo',
                'periode' => 'Mai 2026 – Juil. 2026',
                'missions' => [
                    'Accueil physique, conseil et orientation des clients avec courtoisie.',
                    'Mise en rayon des arrivages, organisation des têtes de gondole et réassort continu.',
                    'Contrôle rigoureux de l’étiquetage, vérification des prix et suivi des DLC/DLUO.',
                    'Tenue du poste de caisse, encaissements rapides et sécurisés (espèces, CB).',
                    'Maintien de la propreté générale des rayons et des espaces de passage.',
                ],
            ],
            [
                'poste' => 'Caissière en pharmacie (stage)',
                'entreprise' => 'Pharmacie Camp 31 juillet – Congo',
                'periode' => 'Janv. 2026 – Avr. 2026',
                'missions' => [
                    'Accueil et prise en charge des patients au comptoir avec écoute active.',
                    'Encaissement des ordonnances et produits de parapharmacie, tenue du tiroir-caisse.',
                    'Réception des commandes fournisseurs, déballage, contrôle de conformité et rangement.',
                    'Participation à l’inventaire des produits et gestion de la propreté du point de vente.',
                ],
            ],
            [
                'poste' => 'Employée polyvalente de restauration',
                'entreprise' => 'Restauration rapide / traditionnelle',
                'periode' => 'Juin 2025',
                'missions' => [
                    'Prise de commande rapide et dynamique au comptoir et en salle, encaissement client.',
                    'Préparation, assemblage et dressage des commandes selon les fiches techniques.',
                    'Gestion du réassort continu des ingrédients et matières premières au poste de travail.',
                    'Service en salle, débarrassage rapide des tables et remise en état des espaces.',
                    'Application stricte des règles d’hygiène alimentaire et de sécurité.',
                ],
            ],
        ];
    }

    public static function competencesCles(): array
    {
        return [
            'Accueil chaleureux & service client',
            'Tenue, contrôle & encaissement de caisse',
            'Normes d’hygiène & chaîne du froid',
            'Mise en rayon, facing & étiquetage',
            'Préparation, assemblage & dressage rapide',
            'Polyvalence salle, comptoir & plonge',
            'Gestion du stress lors des pics de flux',
            'Rigueur, ponctualité & esprit d’équipe',
        ];
    }

    public static function langues(): array
    {
        return [
            ['langue' => 'Français', 'niveau' => 'C2', 'pourcentage' => 100],
            ['langue' => 'Anglais', 'niveau' => 'B2', 'pourcentage' => 72],
        ];
    }

    public static function outils(): array
    {
        return [
            ['nom' => 'Microsoft Word', 'detail' => 'Rédaction de rapports', 'icone' => 'bi-file-earmark-word'],
            ['nom' => 'Microsoft Excel', 'detail' => 'Tableaux, suivi d’inventaire', 'icone' => 'bi-file-earmark-spreadsheet'],
        ];
    }

    public static function loisirs(): array
    {
        return [
            [
                'titre' => 'Sport',
                'icone' => 'bi-heart-pulse',
                'texte' => 'Le sport m’apporte du dynamisme et développe mon esprit collectif : savoir se dépasser, mais aussi avancer ensemble.',
            ],
            [
                'titre' => 'Musique',
                'icone' => 'bi-music-note-beamed',
                'texte' => 'La musique m’accompagne au quotidien : un moment pour me ressourcer, me concentrer et trouver de l’inspiration.',
            ],
            [
                'titre' => 'Lecture',
                'icone' => 'bi-book',
                'texte' => 'Lire nourrit ma curiosité, enrichit mon vocabulaire et m’aide à mieux m’exprimer, à l’écrit comme à l’oral.',
            ],
        ];
    }

    /**
     * Textes de la page d’accueil, en anglais (adresse /) et en français (adresse /fr).
     */
    public static function accueil(string $langue): array
    {
        $textes = [
            'en' => [
                'onglet' => 'Home',
                'kicker' => 'Welcome to my e-portfolio',
                'titre' => 'Networks & Telecommunications student (BUT R&T)',
                'accroche' => 'First-year student in Networks & Telecommunications at IUT de Roanne, I am discovering networks, telecoms and computer science with curiosity and rigour.',
                'btn_portfolio' => 'Explore my e-portfolio',
                'btn_cv' => 'View my resume',
                'btn_contact' => 'Contact me',
                'ville' => 'Roanne, France',
                'annee' => '1st year · 2026-2027',
                'langues' => 'French · English B2',
                'badge_formation' => 'Networks & Telecoms',
                'badge_universite' => 'Jean Monnet University',
                'portrait' => 'Portrait of',
                'mots_kicker' => 'In a few words',
                'mots_titre' => 'Who am I?',
                'formation_titre' => 'My education',
                'formation' => 'Bachelor of Technology (BUT) in Networks & Telecommunications — IUT de Roanne, Jean Monnet University.',
                'formation_lien' => 'My background',
                'experience_titre' => 'My experience',
                'experiences' => '3 jobs in retail, pharmacy and food service: customer care, rigour and teamwork.',
                'experience_lien' => 'My experience',
                'atouts_titre' => 'My strengths',
                'qualites' => ['Dynamic', 'Autonomous', 'Rigorous', 'Team player', 'Punctual', 'Calm under pressure'],
                'atouts_lien' => 'My hobbies',
                'comp_kicker' => 'BUT Networks & Telecommunications',
                'comp_titre' => 'My three',
                'comp_titre_em' => 'core skills',
                'comp_lead' => 'In my first year, I am learning to administer, connect and program. My e-portfolio follows my progress, one learning outcome at a time.',
                'comp_numero' => 'Skill',
                'comp_meta' => 'learning outcomes documented',
                'cta_titre' => 'Let’s talk!',
                'cta_texte' => 'A question about my background, an internship or a project? I will be happy to answer.',
                'cta_contact' => 'Contact me',
                'cta_cv' => 'My resume',
            ],
            'fr' => [
                'onglet' => 'Accueil',
                'kicker' => 'Bienvenue sur mon e-portfolio',
                'titre' => 'Étudiante en BUT Réseaux & Télécommunications',
                'accroche' => 'Étudiante en première année de BUT Réseaux & Télécommunications à l’IUT de Roanne, je découvre les réseaux, les télécoms et l’informatique avec curiosité et rigueur.',
                'btn_portfolio' => 'Découvrir mon e-portfolio',
                'btn_cv' => 'Voir mon CV',
                'btn_contact' => 'Me contacter',
                'ville' => 'Roanne (42300)',
                'annee' => 'RT1 · 1re année · 2026-2027',
                'langues' => 'Français · Anglais B2',
                'badge_formation' => 'Réseaux & Télécoms',
                'badge_universite' => 'Université Jean Monnet',
                'portrait' => 'Portrait de',
                'mots_kicker' => 'En quelques mots',
                'mots_titre' => 'Qui suis-je ?',
                'formation_titre' => 'Ma formation',
                'formation' => 'BUT Réseaux et Télécommunications — IUT de Roanne, Université Jean Monnet.',
                'formation_lien' => 'Mon parcours',
                'experience_titre' => 'Mes expériences',
                'experiences' => '3 expériences dans le commerce, la pharmacie et la restauration : relation client, rigueur et travail en équipe.',
                'experience_lien' => 'Mes expériences',
                'atouts_titre' => 'Mes atouts',
                'qualites' => ['Dynamique', 'Autonome', 'Rigoureuse', 'Esprit d’équipe', 'Ponctuelle', 'Gestion du stress'],
                'atouts_lien' => 'Mes loisirs',
                'comp_kicker' => 'BUT Réseaux & Télécommunications',
                'comp_titre' => 'Mes trois',
                'comp_titre_em' => 'compétences',
                'comp_lead' => 'En première année, j’apprends à administrer, connecter et programmer. Mon e-portfolio suit ma progression, apprentissage par apprentissage.',
                'comp_numero' => 'Compétence',
                'comp_meta' => 'apprentissages renseignés',
                'cta_titre' => 'Envie d’échanger ?',
                'cta_texte' => 'Une question sur mon parcours, un stage ou un projet ? Je vous réponds avec plaisir.',
                'cta_contact' => 'Me contacter',
                'cta_cv' => 'Mon CV',
            ],
        ];

        return $textes[$langue] ?? $textes['fr'];
    }

    /**
     * Les 3 compétences du BUT R&T (niveau 1) et leurs apprentissages critiques (AC).
     *
     * Pour chaque AC :
     *   'contexte', 'realisation', 'apprentissage', 'difficultes' : textes (".\n." = nouveau paragraphe)
     *   'savoir_faire' : liste « Compétences développées »
     *   'captures'     : captures à faire (affichées tant qu'il n'y a pas de preuves)
     *   'preuves'      : images placées dans public/images/, par exemple :
     *       ['image' => 'images/ac11-03-vlan.png', 'legende' => 'Configuration des VLAN sur le switch'],
     * Dès que 'realisation' est rempli, l'AC passe automatiquement en « Renseigné ».
     */
    public static function competences(): array
    {
        $competences = [
            [
                'id' => 'administrer',
                'titre' => 'Administrer les réseaux et l’Internet',
                'titre_en' => 'Administer networks and the Internet',
                'icone' => 'bi-hdd-network',
                'couleur' => '#c4587a',
                'description' => 'Installer, configurer et dépanner les équipements d’un réseau local (switchs, routeurs, postes clients) et comprendre le fonctionnement des systèmes d’exploitation.',
                'bilan' => [
                    'Cette compétence m’a montré qu’administrer un réseau ne se limite pas à configurer des équipements : il faut d’abord penser une architecture cohérente, puis la mettre en place et la vérifier avec méthode.',
                    'Les bases d’électricité m’ont aidée à comprendre ce qui alimente les équipements. La configuration des switchs Cisco m’a appris à segmenter un réseau avec les VLAN et à valider chaque étape. Le travail sur Ubuntu, de l’installation de la machine virtuelle à sa configuration, m’a fait découvrir Linux comme un véritable outil d’administration. L’étude de l’architecture réseau, du modèle OSI et des captures Wireshark m’a permis de relier la théorie à ses effets concrets sur le trafic et la sécurité.',
                    'Je retiens surtout une méthode : analyser avant d’agir, vérifier après chaque modification et chercher l’origine d’un problème plutôt que de multiplier les essais. Je me sens aujourd’hui plus rigoureuse et plus autonome face à un réseau.',
                ],
                'acs' => [
                    [
                        'code' => 'AC11.01',
                        'titre' => 'Maîtriser les lois fondamentales de l’électricité afin d’intervenir sur des équipements de réseaux et télécommunications',
                        'piste' => 'un TP d’électricité : mesures de tension, de courant et de résistance, loi d’Ohm.',
                        'tags' => ['Électricité', 'Loi d’Ohm', 'Lois de Kirchhoff', 'Circuits'],
                        'contexte' => 'TP d’électricité : étudier des circuits simples (montages en série et en parallèle, diviseur de tension) pour comprendre les grandeurs électriques utilisées par les équipements réseaux et télécoms.',
                        'realisation' => 'J’ai calculé les tensions et les courants de plusieurs montages avec la loi d’Ohm (U = R × I) et les lois de Kirchhoff (loi des mailles et loi des nœuds).'
                            ."\n".'J’ai ensuite réalisé les montages et comparé les valeurs mesurées aux valeurs calculées.',
                        'apprentissage' => 'J’ai compris comment la tension et le courant se répartissent dans un circuit, et comment la valeur d’une résistance modifie le comportement du montage. Ces bases servent ensuite à comprendre l’alimentation des équipements et les signaux électriques transportés par les câbles.',
                        'difficultes' => 'Au début, je me trompais dans le sens des tensions en appliquant la loi des mailles, ce qui donnait des résultats incohérents. En notant systématiquement le sens du courant et des tensions sur le schéma avant de calculer, mes résultats sont devenus cohérents avec les mesures.',
                        'savoir_faire' => [
                            'Appliquer la loi d’Ohm.',
                            'Utiliser la loi des mailles et la loi des nœuds.',
                            'Calculer un diviseur de tension.',
                            'Comparer valeurs calculées et valeurs mesurées.',
                        ],
                        'captures' => [
                            'Le schéma du montage avec les grandeurs notées.',
                            'Tes calculs (loi d’Ohm, loi des mailles).',
                            'Le montage réalisé et la mesure correspondante.',
                        ],
                        'preuves' => [],
                    ],
                    [
                        'code' => 'AC11.02',
                        'titre' => 'Comprendre l’architecture et les fondements des systèmes numériques, les principes du codage de l’information, des communications et de l’Internet',
                        'piste' => 'le modèle OSI, un plan d’adressage IP, une capture Wireshark comparant Telnet et SSH.',
                        'tags' => ['Modèle OSI', 'Adressage IP', 'VLAN', 'Wireshark', 'SSH'],
                        'contexte' => 'Projet de conception du réseau d’une entreprise : avant toute configuration, il fallait réfléchir à l’organisation logique du réseau, répartir les adresses IP par service et justifier les choix techniques.',
                        'realisation' => 'J’ai étudié le modèle OSI en m’appuyant sur le rôle des couches 2 (liaison) et 3 (réseau), puis construit un plan d’adressage IP avec un sous-réseau par service.'
                            ."\n".'Avec Wireshark, j’ai comparé une connexion Telnet et une connexion SSH. J’ai enfin vérifié le réseau par des tests de ping : vers la passerelle, entre deux postes d’un même VLAN (réussi) et entre deux VLAN différents (bloqué).',
                        'apprentissage' => 'J’ai vu concrètement la différence entre un protocole qui transmet tout en clair, comme Telnet où le mot de passe apparaît dans la capture, et un protocole chiffré comme SSH. J’ai aussi compris que les VLAN et les sous-réseaux IP sont complémentaires pour organiser le trafic, limiter la diffusion et renforcer la sécurité.',
                        'difficultes' => 'Au départ, je ne voyais pas l’intérêt des VLAN puisque des sous-réseaux IP existaient déjà. En étudiant le fonctionnement du broadcast, j’ai compris que les VLAN limitent la diffusion au niveau du réseau physique (couche 2), alors que les sous-réseaux agissent au niveau IP (couche 3).',
                        'savoir_faire' => [
                            'Situer les équipements et protocoles dans le modèle OSI.',
                            'Construire un plan d’adressage IP cohérent.',
                            'Lire et interpréter une capture Wireshark.',
                            'Comparer Telnet et SSH du point de vue de la sécurité.',
                            'Vérifier la segmentation d’un réseau par des tests de ping.',
                        ],
                        'captures' => [
                            'Schéma de l’architecture réseau de l’entreprise.',
                            'Tableau du plan d’adressage IP.',
                            'Capture Wireshark d’une connexion Telnet (données en clair).',
                            'Capture Wireshark d’une connexion SSH (données chiffrées).',
                            'Ping réussi entre deux postes du même VLAN.',
                            'Ping bloqué entre deux VLAN différents.',
                        ],
                        'preuves' => [],
                    ],
                    [
                        'code' => 'AC11.03',
                        'titre' => 'Configurer les fonctions de base du réseau local',
                        'piste' => 'un TP de configuration d’un switch ou d’un routeur Cisco (VLAN, adresses IP, tests de ping).',
                        'tags' => ['VLAN', 'Switch Cisco', 'Console', 'Trunk', 'Ping'],
                        'contexte' => 'TP réalisé en salle de réseaux sur du matériel Cisco réel. L’objectif : partir de switchs sans aucune configuration et mettre en place un petit réseau local découpé en VLAN.',
                        'realisation' => 'Je me suis connectée au switch par le port console avec PuTTY, puis j’ai créé et nommé plusieurs VLAN. J’ai placé les ports des postes en mode access dans le bon VLAN et configuré le lien entre les deux switchs en mode trunk.'
                            ."\n".'J’ai contrôlé ma configuration avec les commandes show vlan brief et show interfaces trunk, validé le fonctionnement par des tests de ping, puis sauvegardé la configuration sur un serveur TFTP.',
                        'apprentissage' => 'J’ai compris à quoi servent les VLAN : séparer logiquement des postes branchés sur le même matériel. Je fais maintenant bien la différence entre un port access, qui appartient à un seul VLAN, et un port trunk, qui transporte plusieurs VLAN entre deux switchs. J’ai aussi pris l’habitude de vérifier chaque étape avant de passer à la suivante.',
                        'difficultes' => 'Lors des tests, deux postes du même VLAN branchés sur deux switchs différents ne communiquaient pas. Avec la commande show interfaces trunk, j’ai constaté que le lien entre les switchs n’était pas configuré en trunk. Après correction, le ping est passé.',
                        'savoir_faire' => [
                            'Accéder à un switch Cisco par le port console.',
                            'Créer et nommer des VLAN.',
                            'Affecter des ports à un VLAN en mode access.',
                            'Configurer un lien trunk entre deux switchs.',
                            'Vérifier une configuration avec les commandes show et des tests de ping.',
                            'Sauvegarder une configuration sur un serveur TFTP.',
                        ],
                        'captures' => [
                            'Connexion au switch par le câble console (PuTTY).',
                            'Schéma de ton réseau avec les VLAN.',
                            'Résultat de la commande show vlan brief.',
                            'Résultat de la commande show interfaces trunk.',
                            'Ping réussi entre deux postes du même VLAN.',
                            'Sauvegarde de la configuration sur le serveur TFTP.',
                        ],
                        'preuves' => [],
                    ],
                    [
                        'code' => 'AC11.04',
                        'titre' => 'Maîtriser les rôles et les principes fondamentaux des systèmes d’exploitation afin d’interagir avec ceux-ci pour la configuration et l’administration des réseaux et services fournis',
                        'piste' => 'un TP Linux : commandes de base, droits, gestion des fichiers et des utilisateurs.',
                        'tags' => ['Linux', 'Ubuntu', 'Terminal', 'GameShell', 'VirtualBox'],
                        'contexte' => 'Découverte de Linux en ligne de commande, d’abord avec GameShell, un jeu qui apprend les commandes de base, puis sur une machine virtuelle Ubuntu installée dans VirtualBox et utilisée comme poste de test sur le réseau.',
                        'realisation' => 'J’ai terminé les missions de GameShell pour acquérir les commandes de base (cd, ls, cat, cp, mv, chmod…).'
                            ."\n".'Sur la machine virtuelle Ubuntu, j’ai navigué dans l’arborescence, utilisé sudo pour les tâches d’administration, installé des paquets avec apt et attribué une adresse IP fixe à la machine avec Netplan. J’ai ensuite testé la communication entre la VM, le PC Windows et le réseau de la salle.',
                        'apprentissage' => 'J’ai compris le rôle du système d’exploitation dans un réseau, l’organisation des dossiers sous Linux et l’importance des droits. J’ai appris à me servir du terminal comme d’un véritable outil d’administration, et pas seulement comme d’un environnement utilisateur.',
                        'difficultes' => 'Au début, la machine virtuelle ne communiquait pas avec le PC Windows : sa carte réseau était en mode NAT dans VirtualBox. En la passant en mode « Accès par pont », la VM a obtenu une adresse sur le même réseau que le PC et les tests de connectivité ont fonctionné.',
                        'savoir_faire' => [
                            'Utiliser les commandes de base du terminal Linux.',
                            'Naviguer dans l’arborescence et gérer les fichiers.',
                            'Utiliser sudo et comprendre les droits.',
                            'Installer des paquets avec apt.',
                            'Configurer une adresse IP fixe avec Netplan.',
                            'Diagnostiquer un problème réseau lié à la virtualisation.',
                        ],
                        'captures' => [
                            'GameShell terminé.',
                            'Création de la machine virtuelle Ubuntu dans VirtualBox.',
                            'Fichier de configuration Netplan avec l’adresse IP fixe.',
                            'Installation d’un paquet avec apt (par exemple Python).',
                            'Ping entre la VM Ubuntu et le PC Windows.',
                        ],
                        'preuves' => [],
                    ],
                    [
                        'code' => 'AC11.05',
                        'titre' => 'Identifier les dysfonctionnements du réseau local et savoir les signaler',
                        'piste' => 'le diagnostic d’une panne réseau avec ping, ipconfig, traceroute ou Wireshark.',
                        'tags' => ['Diagnostic', 'Ping', 'Commandes show', 'Méthode'],
                        'contexte' => 'Au fil des TP réseau, j’ai été confrontée à plusieurs pannes : il fallait les repérer, en trouver l’origine, les corriger et savoir les expliquer.',
                        'realisation' => 'J’ai suivi une démarche progressive : tester avec ping, vérifier les adresses IP des postes (ipconfig sous Windows), puis contrôler la configuration des équipements avec les commandes show.'
                            ."\n".'J’ai ainsi identifié un lien entre switchs qui n’était pas configuré en trunk, une machine virtuelle en mode NAT qui ne pouvait pas joindre le PC, et des défauts de câblage relevés au Cable IQ, que nous avons signalés dans un tableau.',
                        'apprentissage' => 'J’ai appris à vérifier les choses dans l’ordre : d’abord le lien physique, puis l’adressage IP, puis la configuration des équipements. J’ai aussi compris l’importance de bien décrire une panne (ce qui ne fonctionne pas, ce qui a été testé, la cause trouvée) pour la signaler clairement.',
                        'difficultes' => 'Au début, j’avais tendance à modifier plusieurs réglages à la fois, si bien que je ne savais plus lequel avait réglé le problème. J’ai appris à ne changer qu’un élément à la fois et à retester après chaque modification.',
                        'savoir_faire' => [
                            'Mener un diagnostic étape par étape.',
                            'Utiliser ping, ipconfig et les commandes show.',
                            'Distinguer un problème physique, d’adressage ou de configuration.',
                            'Signaler une panne de façon claire et précise.',
                        ],
                        'captures' => [
                            'Un ping qui échoue, puis qui réussit après correction.',
                            'La commande show interfaces trunk avant et après correction.',
                            'Le réglage NAT → Accès par pont dans VirtualBox.',
                            'Le tableau des défauts de câblage relevés.',
                        ],
                        'preuves' => [],
                    ],
                    [
                        'code' => 'AC11.06',
                        'titre' => 'Installer un poste client, expliquer la procédure mise en place',
                        'piste' => 'l’installation d’un poste ou d’une machine virtuelle (Windows, Linux) avec la procédure rédigée.',
                        'tags' => ['VirtualBox', 'Ubuntu', 'Installation', 'Procédure'],
                        'contexte' => 'Pour les TP Linux, j’ai installé moi-même un poste client : une machine virtuelle Ubuntu dans VirtualBox, prête à être utilisée sur le réseau de la salle.',
                        'realisation' => 'J’ai créé la machine virtuelle (mémoire, disque, carte réseau), installé Ubuntu, effectué les mises à jour et installé les paquets nécessaires avec apt.'
                            ."\n".'J’ai ensuite configuré son adresse IP fixe avec Netplan, vérifié qu’elle communiquait avec le PC Windows et le réseau, et rédigé les étapes pour pouvoir expliquer et refaire la procédure.',
                        'apprentissage' => 'J’ai compris les grandes étapes de l’installation d’un poste et l’intérêt de les documenter : une procédure claire permet à quelqu’un d’autre de reproduire l’installation sans erreur. J’ai aussi vu que le mode réseau choisi pour la VM conditionne sa communication avec le reste du réseau.',
                        'difficultes' => 'Avec le premier choix de carte réseau (NAT), la VM ne pouvait pas communiquer avec le PC. Je l’ai corrigé en passant en mode « Accès par pont » et j’ai ajouté ce point important à ma procédure.',
                        'savoir_faire' => [
                            'Créer et paramétrer une machine virtuelle.',
                            'Installer et mettre à jour Ubuntu.',
                            'Installer des logiciels avec apt.',
                            'Configurer le réseau d’un poste.',
                            'Rédiger une procédure d’installation.',
                        ],
                        'captures' => [
                            'Les paramètres de la machine virtuelle dans VirtualBox.',
                            'L’installation d’Ubuntu en cours.',
                            'Le réglage de la carte réseau en Accès par pont.',
                            'Un extrait de ta procédure écrite.',
                        ],
                        'preuves' => [],
                    ],
                ],
            ],
            [
                'id' => 'connecter',
                'titre' => 'Connecter les entreprises et les usagers',
                'titre_en' => 'Connect businesses and users',
                'icone' => 'bi-broadcast',
                'couleur' => '#9a6fc0',
                'description' => 'Mesurer et analyser des signaux, déployer et contrôler des supports de transmission (cuivre, fibre optique) et savoir communiquer avec des clients et des collaborateurs.',
                'bilan' => [
                    'Cette compétence m’a appris qu’une installation réseau dépend à la fois de la qualité de ses liaisons, de la compréhension des signaux qui y circulent et de la façon dont on présente la solution au client.',
                    'Avec le GBF et l’oscilloscope, j’ai relié les formules du cours aux mesures réelles. Le brassage en baie, la fibre optique et le contrôle du câblage avec le Cable IQ m’ont montré l’importance d’une installation physique soignée et du travail en équipe. Le devis m’a appris à choisir du matériel et à justifier ce choix simplement auprès d’un client non spécialiste.',
                    'Mes expériences dans le commerce m’avaient déjà habituée au contact client : je sais maintenant mettre cette aisance au service d’explications techniques claires.',
                ],
                'acs' => [
                    [
                        'code' => 'AC12.01',
                        'titre' => 'Mesurer, analyser et commenter les signaux',
                        'piste' => 'un TP avec oscilloscope et GBF, ou le contrôle de câbles avec un testeur.',
                        'tags' => ['Câblage cuivre', 'Cable IQ', 'Baie de brassage', 'Mesure'],
                        'contexte' => 'Projet de câblage en salle de réseaux : de nouveaux répartiteurs avaient été ajoutés, et toutes les liaisons cuivre entre la baie et les tables devaient être contrôlées avant d’être mises en service.',
                        'realisation' => 'Avec mon groupe, j’ai testé chaque liaison avec un testeur de câbles Cable IQ : continuité, longueur, câblage des paires et détection des défauts.'
                            ."\n".'Nous avons reporté les résultats prise par prise dans un tableau récapitulatif, en indiquant si la liaison était conforme et, sinon, le défaut constaté.',
                        'apprentissage' => 'J’ai appris à utiliser un appareil de mesure avec méthode et à interpréter ses résultats de façon fiable. J’ai aussi compris qu’un réseau parfaitement configuré peut tout de même ne pas fonctionner à cause d’un simple défaut physique de câblage.',
                        'difficultes' => 'Au début, nous ne maîtrisions pas toutes les fonctions du Cable IQ et certains messages étaient difficiles à interpréter. En reprenant le dossier technique fourni, nous avons revu la procédure et pu réaliser des tests fiables.',
                        'savoir_faire' => [
                            'Utiliser un testeur de câbles réseau (Cable IQ).',
                            'Vérifier la conformité d’une liaison cuivre.',
                            'Repérer et nommer un défaut de câblage.',
                            'Rédiger un relevé de tests clair.',
                            'Se répartir le travail en équipe.',
                        ],
                        'captures' => [
                            'Photo du testeur Cable IQ.',
                            'Photo de la baie et du panneau de brassage.',
                            'Photo du testeur branché sur une prise.',
                            'Tableau récapitulatif des tests.',
                        ],
                        'preuves' => [],
                    ],
                    [
                        'code' => 'AC12.02',
                        'titre' => 'Caractériser des systèmes de transmissions élémentaires et découvrir la modélisation mathématique de leur fonctionnement',
                        'piste' => 'l’étude d’un signal ou d’un filtre simple, avec sa modélisation.',
                        'tags' => ['GBF', 'Oscilloscope', 'Signal périodique', 'Fréquence'],
                        'contexte' => 'TP de mesure : générer des signaux périodiques avec un GBF (générateur basses fréquences), les observer à l’oscilloscope et comparer les mesures avec le modèle mathématique vu en cours.',
                        'realisation' => 'À partir de l’expression d’un signal sinusoïdal, j’ai déterminé ses caractéristiques : valeur moyenne, amplitude, pulsation, fréquence et période.'
                            ."\n".'J’ai réglé le GBF pour produire ce signal, puis mesuré à l’oscilloscope sa période et son amplitude pour vérifier qu’elles correspondaient aux valeurs calculées.',
                        'apprentissage' => 'J’ai fait le lien entre les formules et ce que l’on observe réellement à l’écran : passer de la pulsation à la fréquence (ω = 2πf), puis à la période (T = 1/f), et lire ces grandeurs sur l’oscilloscope en choisissant les bons calibres.',
                        'difficultes' => 'Au départ, la conversion entre pulsation et fréquence me posait problème, ce qui compliquait le réglage du GBF. En appliquant ω = 2πf étape par étape, j’ai trouvé la bonne fréquence et obtenu un signal stable, conforme au calcul.',
                        'savoir_faire' => [
                            'Identifier les paramètres d’un signal périodique.',
                            'Régler un GBF.',
                            'Mesurer une période, une fréquence et une amplitude à l’oscilloscope.',
                            'Comparer une mesure à une valeur théorique.',
                        ],
                        'captures' => [
                            'Le signal affiché à l’oscilloscope avec les mesures.',
                            'Le réglage du GBF.',
                            'Tes calculs (fréquence, période) à côté de la mesure.',
                        ],
                        'preuves' => [],
                    ],
                    [
                        'code' => 'AC12.03',
                        'titre' => 'Déployer des supports de transmission',
                        'piste' => 'un TP de câblage : sertissage RJ45, test de câbles, baie de brassage, fibre optique.',
                        'tags' => ['Brassage', 'Baie réseau', 'Panneau de brassage', 'Fibre optique'],
                        'contexte' => 'TP de câblage en salle réseau : mettre en place les liaisons entre les prises, la baie et les équipements actifs, puis découvrir la fibre optique.',
                        'realisation' => 'J’ai réalisé le brassage dans la baie : relier les prises murales au panneau de brassage, puis le panneau au switch avec des cordons, en repérant chaque liaison.'
                            ."\n".'J’ai aussi travaillé sur la fibre optique : reconnaître les types de fibres et de connecteurs, manipuler des liaisons fibrées et contrôler leur bon fonctionnement.',
                        'apprentissage' => 'J’ai compris l’organisation d’un câblage structuré (prise murale → panneau de brassage → switch) et l’intérêt d’un repérage rigoureux pour intervenir rapidement. La fibre m’a montré un support plus performant que le cuivre sur de longues distances, mais qui demande beaucoup de soin.',
                        'difficultes' => 'Le repérage des liaisons dans la baie demandait beaucoup de rigueur : une erreur d’étiquetage rendait le brassage difficile à suivre. Nous avons tenu un plan de brassage à jour pour savoir à tout moment quelle prise était reliée à quel port.',
                        'savoir_faire' => [
                            'Organiser un brassage dans une baie réseau.',
                            'Repérer et étiqueter des liaisons.',
                            'Différencier cuivre et fibre optique.',
                            'Manipuler des connecteurs et des liaisons fibre.',
                        ],
                        'captures' => [
                            'Photo de la baie et du brassage réalisé.',
                            'Le plan de brassage (prise → port du switch).',
                            'Photo des connecteurs ou de la liaison fibre.',
                        ],
                        'preuves' => [],
                    ],
                    [
                        'code' => 'AC12.05',
                        'titre' => 'Communiquer avec un tiers (client, collaborateur…) et adapter son discours et sa langue à son interlocuteur',
                        'piste' => 'un devis présenté à un client, un oral, une présentation de groupe ou une activité en anglais.',
                        'tags' => ['Devis', 'Communication', 'Matériel réseau', 'Vulgarisation', 'Budget'],
                        'contexte' => 'Projet du département R&T : proposer un devis pour renouveler le matériel passif d’une salle réseau (baie, panneaux de brassage, câbles, prises RJ45, goulottes, fixations) à un client qui n’est pas spécialiste.',
                        'realisation' => 'J’ai recherché et comparé plusieurs références dans un e-catalogue pour choisir le matériel le plus adapté au cahier des charges.'
                            ."\n".'J’ai rédigé un devis détaillé (références, quantités, prix unitaires, coût total) et je l’ai organisé pour présenter d’abord le besoin, puis la solution proposée et enfin le budget.',
                        'apprentissage' => 'J’ai appris à justifier des choix techniques avec des mots simples et à adapter mon vocabulaire à la personne en face de moi. Mes expériences au contact des clients m’ont aidée : expliquer clairement et rassurer fait aussi partie du métier.',
                        'difficultes' => 'Plusieurs références étaient très proches et le choix était difficile. J’ai construit un tableau comparatif (prix, caractéristiques, disponibilité, évolutivité) pour décider. Le premier devis était aussi trop technique pour un non-spécialiste : j’ai simplifié le vocabulaire et ajouté un résumé clair au début du document.',
                        'savoir_faire' => [
                            'Lire un cahier des charges et identifier les besoins.',
                            'Comparer des références de matériel réseau.',
                            'Construire un devis clair et complet.',
                            'Vulgariser des notions techniques.',
                            'Présenter et justifier ses choix de façon professionnelle.',
                        ],
                        'captures' => [
                            'Le tableau du devis (références, quantités, prix).',
                            'Le tableau comparatif des références.',
                            'Une capture de l’e-catalogue utilisé.',
                            'Un schéma simple : prise murale → panneau de brassage → switch.',
                        ],
                        'preuves' => [],
                    ],
                ],
            ],
            [
                'id' => 'programmer',
                'titre' => 'Créer des outils et applications informatiques pour les R&T',
                'titre_en' => 'Create IT tools and applications for networks & telecoms',
                'icone' => 'bi-code-slash',
                'couleur' => '#d08a5c',
                'description' => 'Utiliser les outils informatiques, lire et écrire des programmes, comprendre l’architecture d’un site web et travailler en équipe sur du code.',
                'bilan' => [
                    'Cette compétence m’a fait découvrir la programmation : un programme doit être lu, testé, corrigé et amélioré avant d’être fiable.',
                    'En Python et en C, j’ai appris à traduire un algorithme dans un langage, les structures de base et une vraie méthode de débogage. J’ai aussi réfléchi à la façon de stocker les données, découvert l’architecture d’un site web avec HTML, CSS et Symfony, et utilisé Git et GitHub pour sauvegarder et partager mon travail comme en entreprise.',
                    'Je retiens l’importance d’un code lisible, bien organisé et versionné, qui puisse être compris et repris par d’autres.',
                ],
                'acs' => [
                    [
                        'code' => 'AC13.01',
                        'titre' => 'Utiliser un système informatique et ses outils',
                        'piste' => 'l’utilisation du terminal, d’un éditeur de code, de la suite bureautique ou d’une machine virtuelle.',
                        'tags' => ['Windows', 'Linux', 'VirtualBox', 'Terminal', 'Bureautique'],
                        'contexte' => 'Tout au long du semestre, j’ai utilisé de nombreux outils informatiques : systèmes Windows et Linux, logiciels réseau, outils de développement et bureautique.',
                        'realisation' => 'J’ai travaillé sous Windows et sous Linux (Ubuntu, en machine virtuelle avec VirtualBox). J’ai utilisé le terminal, PuTTY pour accéder aux équipements Cisco et Wireshark pour analyser le trafic.'
                            ."\n".'Pour programmer, j’ai utilisé un éditeur de code (Python et C) ainsi que Git et GitHub. Pour mes comptes rendus et mes tableaux (relevés de tests, devis), j’ai utilisé Word et Excel.',
                        'apprentissage' => 'J’ai appris à choisir l’outil adapté à chaque tâche et à être à l’aise aussi bien avec une interface graphique qu’en ligne de commande. Bien organiser mes fichiers et mes documents de TP m’a aussi fait gagner du temps.',
                        'difficultes' => 'Au début, passer de Windows à Linux n’était pas naturel, car les commandes et l’organisation des fichiers sont différentes. La pratique régulière, avec GameShell puis les TP, m’a permis de devenir beaucoup plus à l’aise.',
                        'savoir_faire' => [
                            'Utiliser Windows et Linux.',
                            'Créer et utiliser une machine virtuelle.',
                            'Utiliser le terminal et des outils réseau (PuTTY, Wireshark).',
                            'Produire des documents avec Word et Excel.',
                        ],
                        'captures' => [
                            'Ton écran avec la VM Ubuntu ouverte dans VirtualBox.',
                            'Le terminal Linux en cours d’utilisation.',
                            'Un compte rendu ou un tableau Excel de TP.',
                        ],
                        'preuves' => [],
                    ],
                    [
                        'code' => 'AC13.02',
                        'titre' => 'Lire, exécuter, corriger et modifier un programme',
                        'piste' => 'des exercices Python : lire, exécuter, corriger et modifier un script.',
                        'tags' => ['Python', 'Langage C', 'Boucles', 'Fonctions', 'Débogage'],
                        'contexte' => 'Initiation à la programmation en Python, langage simple pour apprendre la logique, et en C, langage compilé qui oblige à être précis sur les types et la structure d’un programme.',
                        'realisation' => 'J’ai écrit et exécuté plusieurs programmes : calculs, petits jeux, traitement de chaînes de caractères, somme des entiers de 1 à n en C, et lecture d’une liste de notes pour en calculer la somme, la moyenne et la note maximale, en Python puis en C.'
                            ."\n".'J’ai utilisé des conditions, des boucles, des fonctions et des tableaux, puis testé chaque programme avec des valeurs normales, des cas limites et des saisies incorrectes.',
                        'apprentissage' => 'J’ai appris à découper un problème en étapes avant de coder, à lire un programme existant pour comprendre ce qu’il fait et à me servir des messages d’erreur pour localiser un problème. Écrire le même traitement en Python et en C m’a montré ce qui relève de l’algorithme et ce qui dépend du langage (types, compilation, affichage avec printf).',
                        'difficultes' => 'En Python, j’ai rencontré des erreurs d’indentation et d’indice dans les listes, ainsi que des difficultés avec les majuscules et minuscules dans les chaînes. En C, j’ai eu des erreurs de syntaxe, des dépassements d’indice dans les tableaux et des affichages incorrects avec printf. Je les ai corrigées en relisant le code ligne par ligne, en lisant attentivement les messages du compilateur, en affichant les valeurs intermédiaires et en testant plusieurs cas.',
                        'savoir_faire' => [
                            'Utiliser des conditions et des boucles.',
                            'Écrire des fonctions simples et réutilisables.',
                            'Manipuler des tableaux et des chaînes de caractères.',
                            'Compiler et exécuter un programme en C.',
                            'Lire un message d’erreur et corriger un programme.',
                            'Tester un programme avec différents cas.',
                        ],
                        'captures' => [
                            'Un programme Python avec une boucle et une condition.',
                            'Le programme C qui calcule la somme des entiers de 1 à n.',
                            'Le calcul de la moyenne des notes, en Python et en C.',
                            'L’exécution d’un programme avec saisie et résultat.',
                            'Un message d’erreur et le code corrigé.',
                        ],
                        'preuves' => [],
                    ],
                    [
                        'code' => 'AC13.03',
                        'titre' => 'Traduire un algorithme, dans un langage et pour un environnement donné',
                        'piste' => 'la traduction d’un algorithme (pseudo-code) en programme Python.',
                        'tags' => ['Algorithme', 'Pseudo-code', 'Python', 'Langage C'],
                        'contexte' => 'En programmation, chaque exercice commençait par la réflexion : écrire l’algorithme avant de le traduire dans un langage précis, en Python puis en C.',
                        'realisation' => 'J’ai écrit des algorithmes en pseudo-code (somme des entiers de 1 à n, moyenne et maximum d’une liste de notes), puis je les ai traduits en Python et en C.'
                            ."\n".'Pour un même algorithme, j’ai adapté l’écriture à chaque langage : déclaration des types et des tableaux et compilation en C, listes, indentation et exécution directe en Python.',
                        'apprentissage' => 'J’ai compris qu’un algorithme est indépendant du langage : la logique reste la même, seule la façon de l’écrire change. Cette méthode m’aide à réfléchir avant de coder et à faire moins d’erreurs.',
                        'difficultes' => 'En passant de Python au C, j’oubliais de déclarer les types des variables ou la taille des tableaux. Comparer les deux versions ligne par ligne et lire les messages du compilateur m’a aidée à corriger ces oublis.',
                        'savoir_faire' => [
                            'Écrire un algorithme en pseudo-code.',
                            'Traduire un algorithme en Python.',
                            'Traduire un algorithme en C.',
                            'Adapter un programme aux spécificités d’un langage.',
                        ],
                        'captures' => [
                            'Un algorithme écrit en pseudo-code.',
                            'Sa traduction en Python.',
                            'Sa traduction en C et son exécution.',
                        ],
                        'preuves' => [],
                    ],
                    [
                        'code' => 'AC13.04',
                        'titre' => 'Connaître l’architecture et les technologies d’un site Web',
                        'piste' => 'ce site e-portfolio, réalisé avec HTML, CSS, Twig et Symfony.',
                        'tags' => ['HTML', 'CSS', 'Twig', 'Symfony', 'Git'],
                        'contexte' => 'En TP, j’ai découvert les langages du web avec HTML et CSS. Je me suis ensuite appuyée sur mon e-portfolio, construit avec le framework Symfony, pour comprendre l’architecture d’un site dynamique.',
                        'realisation' => 'En TP HTML/CSS, j’ai structuré des pages avec les balises HTML et je les ai mises en forme avec des feuilles de style CSS.'
                            ."\n".'J’ai ensuite étudié l’architecture de mon e-portfolio : des routes associent chaque adresse (/, /e-portfolio, /contact…) à un contrôleur PHP, qui transmet les données aux templates Twig chargés de l’affichage ; l’apparence est gérée par une feuille CSS, et le code est versionné avec Git et publié sur GitHub.',
                        'apprentissage' => 'J’ai compris la différence entre un site statique, fait de pages HTML écrites à la main, et un site dynamique, dont les pages sont générées par le serveur. J’ai aussi vu l’intérêt de séparer les rôles : HTML pour la structure, CSS pour l’apparence, contrôleur pour la logique et templates pour l’affichage.',
                        'difficultes' => 'Au départ, il n’était pas évident de savoir quel fichier modifier pour changer un élément du site. En suivant le chemin d’une page (route → contrôleur → template → CSS), j’ai compris l’organisation du projet et je m’y retrouve maintenant facilement.',
                        'savoir_faire' => [
                            'Structurer une page en HTML.',
                            'Mettre en forme une page avec CSS.',
                            'Expliquer le rôle des routes, du contrôleur et des templates Twig.',
                            'Différencier un site statique et un site dynamique.',
                        ],
                        'captures' => [
                            'Une page HTML/CSS réalisée en TP et son code.',
                            'L’arborescence du projet Symfony (src, templates, assets).',
                            'Le contrôleur et un template Twig côte à côte.',
                        ],
                        'preuves' => [],
                    ],
                    [
                        'code' => 'AC13.05',
                        'titre' => 'Choisir les mécanismes de gestion de données adaptés au développement de l’outil et argumenter ses choix',
                        'piste' => 'le stockage de données en mémoire (liste) ou dans un fichier, avec la justification du choix.',
                        'tags' => ['Mémoire vive', 'Fichiers', 'Listes', 'Persistance'],
                        'contexte' => 'En programmant, j’ai dû réfléchir à la meilleure façon de stocker les informations : certaines ne servent que pendant l’exécution du programme, d’autres doivent être conservées pour être relues plus tard.',
                        'realisation' => 'Dans un programme de calcul de moyenne, j’ai stocké les notes dans un tableau (une liste en Python) pour faire les calculs rapidement en mémoire.'
                            ."\n".'Dans un exercice de traitement de texte, j’ai enregistré le résultat dans un fichier pour que l’utilisateur puisse le retrouver après la fermeture du programme. Mon site e-portfolio suit la même logique : les textes sont séparés de la mise en page (templates Twig).',
                        'apprentissage' => 'J’ai compris qu’il faut adapter le stockage au besoin : la mémoire vive pour des traitements rapides et temporaires, un fichier pour conserver l’information dans la durée. Séparer les données de leur affichage rend aussi un outil plus clair et plus simple à modifier.',
                        'difficultes' => 'J’ai constaté que si un programme s’arrête avant d’avoir fermé son fichier, les données peuvent ne pas être enregistrées. J’ai donc pris l’habitude de fermer explicitement les fichiers (close() en Python, fclose() en C) et d’utiliser des noms de fichiers et des formats clairs.',
                        'savoir_faire' => [
                            'Choisir un support de données adapté au besoin.',
                            'Utiliser un tableau ou une liste pour des calculs en mémoire.',
                            'Écrire et relire des données dans un fichier.',
                            'Argumenter un choix technique.',
                        ],
                        'captures' => [
                            'Le code qui stocke les notes dans un tableau ou une liste.',
                            'Le code qui écrit dans un fichier, et le fichier obtenu.',
                            'Un schéma : programme ↔ mémoire vive ↔ fichier sur le disque.',
                        ],
                        'preuves' => [],
                    ],
                    [
                        'code' => 'AC13.06',
                        'titre' => 'S’intégrer dans un environnement propice au développement et au travail collaboratif',
                        'piste' => 'un travail avec Git et GitHub : dépôt, commits, historique et partage du code.',
                        'tags' => ['Git', 'GitHub', 'Commits', 'Historique', 'Travail collaboratif'],
                        'contexte' => 'Pour développer mon site e-portfolio, j’ai mis en place un environnement de travail avec Git en local et GitHub comme dépôt distant, afin de suivre l’évolution du projet et de pouvoir le récupérer depuis n’importe quel poste.',
                        'realisation' => 'J’ai initialisé un dépôt Git local, créé un dépôt sur GitHub et relié les deux. J’ai ensuite enregistré mes modifications par des commits réguliers et je les ai envoyées sur GitHub avec git push.',
                        'apprentissage' => 'J’ai appris les commandes essentielles de Git (init, add, commit, push, pull, log) et compris le rôle du dépôt distant et des branches. Un historique clair permet de savoir qui a modifié quoi et de revenir en arrière en cas d’erreur, ce qui est indispensable pour travailler à plusieurs.',
                        'difficultes' => 'J’ai eu des difficultés de synchronisation entre le dépôt local et GitHub lors des push et des pull, et certains de mes messages de commit étaient trop vagues. J’ai pris l’habitude de vérifier l’état du dépôt avec git status avant chaque commit et de rédiger des messages précis, commençant par un verbe d’action.',
                        'savoir_faire' => [
                            'Initialiser un dépôt Git local.',
                            'Relier un dépôt local à GitHub.',
                            'Valider ses modifications par des commits réguliers.',
                            'Consulter l’historique du projet.',
                            'Envoyer et récupérer du code (push, pull).',
                        ],
                        'captures' => [
                            'Le dépôt GitHub du site (github.com/noellamichelle/E.portfolio).',
                            'L’historique des commits (git log ou onglet Commits).',
                            'Le terminal avec git status, git commit et git push.',
                        ],
                        'preuves' => [],
                    ],
                ],
            ],
        ];

        // Calcul automatique de l’avancement (ne pas modifier).
        foreach ($competences as &$competence) {
            $renseignes = 0;
            foreach ($competence['acs'] as &$ac) {
                $ac['complete'] = '' !== trim($ac['realisation']);
                $renseignes += $ac['complete'] ? 1 : 0;
            }
            unset($ac);
            $total = \count($competence['acs']);
            $competence['renseignes'] = $renseignes;
            $competence['progression'] = $total > 0 ? (int) round($renseignes / $total * 100) : 0;
        }
        unset($competence);

        return $competences;
    }
}
