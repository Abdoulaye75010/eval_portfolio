# Evaluation

## Contexte

Voici un projet Laravel 12 pour un site portfolio.

La partie front-office est composée de deux pages :
- une page d'accueil présentant la personne
- une page listant tous les projets

La partie back-office conteint un crud permettant de gérer les projets présentés sur le site. 

Pour information, le site est multi-lingue.

Les fichiers de migrations permettant de créer la base de données sont fournis. 
Des seeders sont aussi mis à votre disposition afin de pouvoir créer un utilisateur Administrateur et quelques projets. Etudiez les seeders pour connaitre l'identifiant et le mot de passe de l'utilisateur Administrateur.

## Consignes

Ce projet contient quelques corrections que vous devrez apporter.

Pour cela, vous commencerez par copier ce dépôt sur votre machine et configurer votre environnement de développement afin de pouvoir lancer le projet.

Vous apporterez les corrections décrites ci-dessous que vous mettrez dans un dépôt sur votre GitHub. Vous prendrez soins de faire un commit par correction apportée.

### Partie front-end

Les corrections front-end à apporter sont les suivantes :

- Le bouton burger qui apparait lorsqu'on est en version mobile contient un bug : il ne déclenche pas l'affichage du menu lorsqu'on clique dessus

- La section __Compétences__ de la page d'accueil n'est pas responsive : il faut qu'il y est 3 colonnes en desktop (>=1024px), 2 colonnes en tablette (>=768px et <1024px) et 1 colonne en mobile (<768px). 

### Partie back-end

Les corrections back-end à apporter sont les suivantes :

- Lorsqu'on veut afficher un projet depuis la partie publique du site, une erreur est soulevée et la page ne s'affiche pas.

- Lorsque'on tente de modifier un projet existant depuis l'interface d'administration, il est impossible de sauvegarder et une erreur est déclenchée.

