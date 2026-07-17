<?php
require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/Auth.php';
require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/bootstrap.php';
foreach (glob(__DIR__ . '/../src/Controllers/*.php') as $c) require $c;

forge_bootstrap();
Auth::start();

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim($uri, '/') ?: '/';
$method = $_SERVER['REQUEST_METHOD'];

// public routes
if ($uri === '/login')  { AuthController::login();  exit; }
if ($uri === '/logout') { AuthController::logout(); exit; }

// everything else requires a logged-in staff member
if (!Auth::check()) { header('Location: /login'); exit; }

$routes = [
  '/'                => ['DashboardController','index'],
  '/leads'           => ['LeadsController','index'],
  '/clients'         => ['ClientsController','index'],
  '/proposals'       => ['SalesController','proposals'],
  '/estimates'       => ['SalesController','estimates'],
  '/invoices'        => ['InvoicesController','index'],
  '/payments'        => ['SalesController','payments'],
  '/credit-notes'    => ['SalesController','creditNotes'],
  '/items'           => ['SalesController','items'],
  '/expenses'        => ['OpsController','expenses'],
  '/contracts'       => ['OpsController','contracts'],
  '/projects'        => ['OpsController','projects'],
  '/tasks'           => ['OpsController','tasks'],
  '/tickets'         => ['TicketsController','index'],
  '/knowledge-base'  => ['MoreController','kb'],
  '/calendar'        => ['MoreController','calendar'],
  '/goals'           => ['MoreController','goals'],
  '/announcements'   => ['MoreController','announcements'],
  '/surveys'         => ['MoreController','surveys'],
  '/reports'         => ['MoreController','reports'],
  '/staff'           => ['MoreController','staff'],
  '/settings'        => ['MoreController','settings'],
]

// dynamic: /clients/{id}, /tickets/{id}, /invoices/{id}
if (preg_match('#^/clients/(\d+)$#',  $uri, $m)) { ClientsController::show((int)$m[1]);  exit; }
if (preg_match('#^/tickets/(\d+)/reply$#', $uri, $m) && $method==='POST') { TicketsController::reply((int)$m[1]); exit; }
if (preg_match('#^/tickets/(\d+)$#',  $uri, $m)) { TicketsController::show((int)$m[1]);  exit; }
if (preg_match('#^/invoices/(\d+)$#', $uri, $m)) { InvoicesController::show((int)$m[1]); exit; }

if (isset($routes[$uri])) { [$cls,$fn] = $routes[$uri]; $cls::$fn(); exit; }

http_response_code(404);
view('dashboard', ['notFound' => true]);
