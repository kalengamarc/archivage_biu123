<?php
// Configuration de l'application
return [
    'name' => 'Archivage BIU',
    'url' => 'http://' . $_SERVER['HTTP_HOST'] . '/archivage_biu123/public',
    'timezone' => 'Europe/Paris',
    'debug' => true,
    
    // Configuration de la base de données
    'db' => [
        'host' => 'localhost',
        'name' => 'archivage',
        'user' => 'root',
        'pass' => ''
    ],
    
    // Répertoires
    'upload_dir' => __DIR__ . '/../public/uploads',
    'max_upload_size' => 10 * 1024 * 1024, // 10MB
    
    // Types de fichiers autorisés
    'allowed_file_types' => [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'image/jpeg',
        'image/png',
        'image/gif',
        'text/plain'
    ],
    
    // Extensions de fichiers autorisées
    'allowed_extensions' => [
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'gif', 'txt'
    ]
];
