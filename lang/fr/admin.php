<?php

return [
    // Authentification
    'login_title'        => 'Connexion Administration',
    'login_email'        => 'Adresse e-mail',
    'login_password'     => 'Mot de passe',
    'login_remember'     => 'Se souvenir de moi',
    'login_submit'       => 'Se connecter',
    'logout'             => 'Déconnexion',
    'invalid_credentials'=> 'Ces identifiants ne correspondent à aucun compte.',
    'not_admin'          => "Vous n'avez pas les droits d'accès à l'administration.",
    'forbidden'          => 'Accès refusé.',

    // Tableau de bord
    'dashboard'          => 'Tableau de bord',
    'welcome'            => 'Bienvenue dans votre espace d\'administration.',

    // Projets
    'projects'            => 'Projets',
    'new_project'         => 'Nouveau projet',
    'edit_project'        => 'Modifier le projet',
    'delete_project'      => 'Supprimer',
    'confirm_delete'      => 'Êtes-vous sûr de vouloir supprimer ce projet ?',
    'project_created'     => 'Projet créé avec succès.',
    'project_updated'     => 'Projet mis à jour avec succès.',
    'project_deleted'     => 'Projet supprimé avec succès.',
    'no_projects'         => 'Aucun projet pour le moment.',

    // Champs du formulaire
    'form_lang_fr'         => 'Contenu en français',
    'form_lang_en'         => 'Content in English',
    'form_title'           => 'Titre',
    'form_short_desc'      => 'Courte description (max 160 caractères)',
    'form_description'     => 'Description complète',
    'form_image'           => 'Image du projet',
    'form_current_image'   => 'Image actuelle',
    'form_github'          => 'URL GitHub',
    'form_demo'            => 'URL Démo',
    'form_technologies'    => 'Technologies (séparées par des virgules)',
    'form_technologies_ph' => 'Ex : Laravel, Vue.js, MySQL',
    'form_featured'        => 'Mettre en avant sur la page d\'accueil',
    'form_published'       => 'Publier le projet',
    'form_order'           => 'Ordre d\'affichage',
    'form_save'            => 'Enregistrer',
    'form_cancel'          => 'Annuler',

    // Statuts
    'status_featured'   => 'En avant',
    'status_published'  => 'Publié',
    'status_draft'      => 'Brouillon',
    'status_yes'        => 'Oui',
    'status_no'         => 'Non',

    // Table headers
    'th_title'      => 'Titre',
    'th_status'     => 'Statut',
    'th_featured'   => 'En avant',
    'th_order'      => 'Ordre',
    'th_actions'    => 'Actions',

    // Alertes globales
    'validation_errors_title' => 'Veuillez corriger les erreurs suivantes :',

    // Validation — profil
    'val_name_required'      => 'Le nom est obligatoire.',
    'val_name_max'           => 'Le nom ne peut pas dépasser 255 caractères.',
    'val_email_required'     => 'L\'adresse e-mail est obligatoire.',
    'val_email_invalid'      => 'Veuillez saisir une adresse e-mail valide.',
    'val_email_unique'       => 'Cette adresse e-mail est déjà utilisée par un autre compte.',
    'val_current_password_required' => 'Le mot de passe actuel est obligatoire pour enregistrer toute modification.',
    'val_current_password_wrong'    => 'Le mot de passe actuel saisi est incorrect.',
    'val_password_confirmed' => 'La confirmation du mot de passe ne correspond pas.',
    'val_password_min'       => 'Le mot de passe doit contenir au moins 8 caractères.',

    // Profil
    'profile_title'            => 'Mon profil',
    'profile_subtitle'         => 'Modifiez vos informations personnelles et votre mot de passe.',
    'profile_section_info'     => 'Informations générales',
    'profile_section_password' => 'Changer le mot de passe',
    'profile_password_hint'         => 'Laissez vide pour conserver le mot de passe actuel.',
    'profile_password_requirements' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.',
    'profile_name'             => 'Nom',
    'profile_email'            => 'Adresse e-mail',
    'profile_section_confirm'  => 'Confirmation de l\'identité',
    'profile_confirm_hint'     => 'Saisissez votre mot de passe actuel pour confirmer et enregistrer les modifications.',
    'profile_current_password' => 'Mot de passe actuel',
    'profile_password'         => 'Nouveau mot de passe',
    'profile_password_confirm' => 'Confirmer le mot de passe',
    'profile_updated'          => 'Profil mis à jour avec succès.',
];
