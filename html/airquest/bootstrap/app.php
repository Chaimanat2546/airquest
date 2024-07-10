<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\Admin;
use App\Http\Middleware\Tourist;
use App\Http\Middleware\Manager;
use App\Http\Middleware\RoleChecker;
use App\Http\Middleware\Store;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->appendToGroup('admin',[
            Admin::class,
        ]);
        $middleware->appendToGroup('tourist',[
            Tourist::class,
        ]);
        $middleware->appendToGroup('manager',[
            Manager::class,
        ]);
        $middleware->appendToGroup('store',[
            Store::class,
        ]);
        $middleware->appendToGroup('role-checker',[
            RoleChecker::class,
        ]);
        $middleware->alias(['socialite' => Laravel\Socialite\Facades\Socialite::class]);
        $middleware->alias(['Excel' => Maatwebsite\Excel\Facades\Excel::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
