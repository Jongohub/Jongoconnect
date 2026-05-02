<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController – shared helpers for all controllers.
 */
abstract class BaseController extends Controller
{
    // No type declarations — CI4 4.5 parent defines these without types
    protected $request;
    protected $helpers = ['url', 'form', 'html', 'text'];

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
    }
}
