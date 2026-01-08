<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/autoload.php';

use App\Core\Request;
use App\Core\Router;
use App\Core\Session;

date_default_timezone_set('Asia/Makassar');

Session::start();

$router = new Router(new Request());

require_once __DIR__ . '/../routes/web.php';

$router->resolve();

