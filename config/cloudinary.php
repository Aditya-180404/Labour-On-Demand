<?php
if (!defined('EXECUTION_ALLOWED')) {
    define('EXECUTION_ALLOWED', true); // Temporarily allow for config setup or adjust as per project standard
}

// Cloudinary Configuration
if (!defined('CLOUDINARY_CLOUD_NAME')) define('CLOUDINARY_CLOUD_NAME', 'dkrv5ryn3');
if (!defined('CLOUDINARY_API_KEY')) define('CLOUDINARY_API_KEY', '585677224659683');
if (!defined('CLOUDINARY_API_SECRET')) define('CLOUDINARY_API_SECRET', 'Inl9Ge31k0gOKu57JMCA2UB_54s');

// Folder structure
if (!defined('CLD_FOLDER_USERS')) define('CLD_FOLDER_USERS', 'users/profile/');
if (!defined('CLD_FOLDER_WORKER_PROFILE')) define('CLD_FOLDER_WORKER_PROFILE', 'workers/profile/');
if (!defined('CLD_FOLDER_WORKER_DOCS')) define('CLD_FOLDER_WORKER_DOCS', 'workers/documents/');
if (!defined('CLD_FOLDER_WORKER_PREV_WORK')) define('CLD_FOLDER_WORKER_PREV_WORK', 'workers/previous_work/');
if (!defined('CLD_FOLDER_WORKER_WORK_DONE')) define('CLD_FOLDER_WORKER_WORK_DONE', 'workers/work_done/');
?>
