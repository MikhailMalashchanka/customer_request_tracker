<?php
session_start();

require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/config.php';

use App\Database;
use App\Auth;
use App\TaskController;
use App\AdminController;

header('Content-Type: application/json; charset=utf-8');

$dbConf = $config['db'] ?? [];
$db = (new Database($dbConf))->pdo();
$auth = new Auth($db);
$taskCtrl = new TaskController($db, $auth);
$adminCtrl = new AdminController($db, $auth);

$rawPath = $_GET['path'] ?? '';
$parts = explode('?', $rawPath, 2);
$path = $parts[0];
$qs = $parts[1] ?? '';
parse_str($qs, $qsParams);
$method = $_SERVER['REQUEST_METHOD'];

$input = json_decode(file_get_contents('php://input'), true) ?? [];

if ($path === 'register' && $method === 'POST') {
    echo json_encode($auth->register(
        $input['email'] ?? '',
        $input['password'] ?? '',
        $input['name'] ?? ''
    ));
    exit;
}

if ($path === 'login' && $method === 'POST') {
    echo json_encode($auth->login(
        $input['email'] ?? '',
        $input['password'] ?? ''
    ));
    exit;
}

if ($path === 'logout') {
    $auth->logout();
    echo json_encode(['ok' => true]);
    exit;
}

if ($path === 'me') {
    echo json_encode(['user' => $auth->user()]);
    exit;
}


$protected_prefixes = ['tasks','task','responses','admin','tags','statuses'];
foreach ($protected_prefixes as $section) {
    if (strpos($path, $section) === 0) {
        $auth->ensure();
        break;
    }
}

if ($path === 'tasks' && $method === 'GET') {
    $taskCtrl->listTasks();
    exit;
}

if ($path === 'tasks' && $method === 'POST') {
    $taskCtrl->createTask($input, $auth->user());
    exit;
}

if (preg_match('#^task/(\d+)$#', $path, $m) && $method === 'GET') {
    $taskCtrl->getTask((int)$m[1]);
    exit;
}

if (preg_match('#^task/(\d+)$#', $path, $m) && $method === 'PUT') {
    $taskCtrl->updateTask((int)$m[1], $input);
    exit;
}

if (preg_match('#^task/(\d+)$#', $path, $m) && $method === 'DELETE') {
    $taskCtrl->deleteTask((int)$m[1]);
    exit;
}

if (preg_match('#^task/(\d+)/responses$#', $path, $m) && $method === 'POST') {
    $taskCtrl->addResponse((int)$m[1], $input, $auth->user());
    exit;
}

if ($path === 'tags' && $method === 'GET') {
    $adminCtrl->listTags();
    exit;
}
if ($path === 'tags' && $method === 'POST') {
    $adminCtrl->createTag($input);
    exit;
}
if ($path === 'statuses' && $method === 'GET') {
    $adminCtrl->listStatuses();
    exit;
}
if ($path === 'statuses' && $method === 'POST') {
    $adminCtrl->createStatus($input);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Маршрут не найден']);
