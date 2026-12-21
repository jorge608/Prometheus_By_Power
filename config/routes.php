<?php
use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {

    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {

        $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);

        $builder->connect('/login', ['controller' => 'Usuarios', 'action' => 'login']);
        $builder->connect('/register', ['controller' => 'Usuarios', 'action' => 'register']);
        $builder->connect('/logout', ['controller' => 'Usuarios', 'action' => 'logout']);
        $builder->connect('/administracion', ['controller' => 'Administracion', 'action' => 'index']);

        $builder->connect('/paciente', ['controller' => 'Paciente', 'action' => 'index']);
        $builder->connect('/paciente/perfil', ['controller' => 'Paciente', 'action' => 'perfil']);
        $builder->connect('/medico', ['controller' => 'Medico', 'action' => 'index']);
        $builder->connect('/recepcionista', ['controller' => 'Recepcionista', 'action' => 'index']);
        $builder->connect('/enfermeria', ['controller' => 'Enfermeria', 'action' => 'index']);
        $builder->connect('/enfermeria/perfil', ['controller' => 'Enfermeria', 'action' => 'perfil']);

        $builder->connect(
            '/paciente/triaje-chat/{id}',
            ['controller' => 'Paciente', 'action' => 'triajeChat'],
            ['pass' => ['id'], 'id' => '\d+']
        );
        $builder->connect(
            '/enfermeria/triaje-chat/{id}',
            ['controller' => 'Enfermeria', 'action' => 'triajeChat'],
            ['pass' => ['id'], 'id' => '\d+']
        );
        $builder->connect(
            '/enfermeria/triaje-chat',
            ['controller' => 'Enfermeria', 'action' => 'triajeChat']
        );

        $builder->connect(
            '/enfermeria/confirmar-triaje/{id}',
            ['controller' => 'Enfermeria', 'action' => 'confirmarTriaje'],
            ['pass' => ['id'], 'id' => '\d+']
        );

        $builder->connect(
            '/medico/triaje-chat/{id}',
            ['controller' => 'Medico', 'action' => 'triajeChat'],
            ['pass' => ['id'], 'id' => '\d+']
        );
        $builder->connect(
            '/triaje-mensajes/chat/{id}',
            ['controller' => 'TriajeMensajes', 'action' => 'chat'],
            ['pass' => ['id'], 'id' => '\d+']
        );

        $builder->connect('/cita/add', ['controller' => 'Cita', 'action' => 'add']);
        $builder->connect('/pages/*', 'Pages::display');
        $builder->fallbacks();
    });
};