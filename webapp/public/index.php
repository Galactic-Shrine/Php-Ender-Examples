<?php
declare(strict_types=1);
require dirname(__DIR__, 3) . '/tests/bootstrap.php'; // Monorepo developer demo.

use GalacticShrine\Ender\WebAppBundle\WebAppFactory;
use GalacticShrine\Ender\HttpFoundation\Request;
use GalacticShrine\Ender\TextManager\TextManager;

$Project = dirname(__DIR__);
$Locale = in_array($_GET['lang'] ?? '', ['fr', 'en'], true) ? $_GET['lang'] : 'fr';
$App = WebAppFactory::Create($Project, $Project . '/templates', LoadDotenv: false, Locale: $Locale);
$Translator = $App->Runtime()->Services()->Get(TextManager::class);
$Catalog = json_decode('{"fr": {"demo.brand_home": "Accueil Ender", "demo.navigation_label": "Navigation principale", "demo.nav_features": "Composants", "demo.nav_architecture": "Architecture", "demo.hero_title": "Une nouvelle vision du", "demo.hero_accent": "framework PHP.", "demo.hero_description": "Un framework modulaire et autonome pour cr\u00e9er des applications web, des API, des outils console et des microservices. Odyssey TE est int\u00e9gr\u00e9 par d\u00e9faut aux applications web.", "demo.explore": "D\u00e9couvrir les composants", "demo.architecture": "Notre architecture", "demo.default": "activ\u00e9 par d\u00e9faut", "demo.features_title": "Con\u00e7u pour chaque type de projet", "demo.features_description": "Des composants ind\u00e9pendants, installables selon vos besoins.", "demo.architecture_title": "Un socle ind\u00e9pendant. Des possibilit\u00e9s ouvertes.", "demo.architecture_description": "Ender maintient ses propres composants sans d\u00e9pendance obligatoire \u00e0 Symfony ou Twig. Odyssey TE se charge du rendu web et reste utilisable ind\u00e9pendamment.", "demo.code_greeting": "Bonjour Ender", "demo.code_card": "Composant isol\u00e9", "demo.card1_title": "Applications web", "demo.card1_body": "Layouts, composants, assets et pages propuls\u00e9es par Odyssey TE.", "demo.card2_title": "API et microservices", "demo.card2_body": "Routage HTTP, autorisations, messages et transports optionnels.", "demo.card3_title": "Applications console", "demo.card3_body": "Commandes CLI, workers, \u00e9v\u00e9nements et runtime autonome."}, "en": {"demo.brand_home": "Ender home", "demo.navigation_label": "Main navigation", "demo.nav_features": "Components", "demo.nav_architecture": "Architecture", "demo.hero_title": "A new vision for", "demo.hero_accent": "PHP frameworks.", "demo.hero_description": "A modular and independent framework for web applications, APIs, command-line tools and microservices. Odyssey TE powers web rendering by default.", "demo.explore": "Explore components", "demo.architecture": "Our architecture", "demo.default": "enabled by default", "demo.features_title": "Built for every kind of project", "demo.features_description": "Independent components that you install as needed.", "demo.architecture_title": "Independent foundations. Open possibilities.", "demo.architecture_description": "Ender maintains its own components without a mandatory Symfony or Twig dependency. Odyssey TE handles web rendering and works independently.", "demo.code_greeting": "Hello Ender", "demo.code_card": "Isolated component", "demo.card1_title": "Web applications", "demo.card1_body": "Layouts, components, assets and pages powered by Odyssey TE.", "demo.card2_title": "APIs and microservices", "demo.card2_body": "HTTP routing, permissions, messaging and optional transports.", "demo.card3_title": "Console applications", "demo.card3_body": "CLI commands, workers, events and independent runtime."}}', true, flags: JSON_THROW_ON_ERROR);
foreach ($Catalog as $Language => $Entries) {
    foreach ($Entries as $Key => $Value) { $Translator->addText($Language, $Key, $Value); }
}
$Features = [
    ['number' => '01', 'icon' => 'W', 'title' => 'demo.card1_title', 'description' => 'demo.card1_body'],
    ['number' => '02', 'icon' => 'A', 'title' => 'demo.card2_title', 'description' => 'demo.card2_body'],
    ['number' => '03', 'icon' => 'C', 'title' => 'demo.card3_title', 'description' => 'demo.card3_body'],
];
$App->Router()->Add(['GET'], '/', static fn () => $App->View('home.odyssey', [
    'locale' => $Locale, 'features' => $Features,
]));
try { $App->Handle(Request::FromGlobals())->Send(); }
finally { $App->Terminate(); }
