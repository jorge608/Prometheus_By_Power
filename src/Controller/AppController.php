<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Event\EventInterface;
use Cake\Http\Response;

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @link https://book.cakephp.org/5/en/controllers.html#the-app-controller
 */
class AppController extends Controller
{
    /**
     * Initialization hook method.
     *
     * Use this method to add common initialization code like loading components.
     *
     * e.g. `$this->loadComponent('FormProtection');`
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');
        $this->loadComponent('Authentication.Authentication');

    }

    /**
     * Before filter hook method.
     *
     * @param EventInterface $event The event instance.
     * @return void
     */

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
    }

    /**
     * Método centralizado para validar el rol del usuario.
     * Devuelve un objeto Response si no tiene permiso (para redirigir),
     * o null si el usuario SÍ tiene permiso para continuar.
     * 
     * @param array<int, string> $allowedRoles Ejemplo: ['admin', 'medico']
     * @return Response|null
    */

    protected function checkRole(array $allowedRoles, ?array $fallbackRoute = null): ?Response
    {
        $identity = $this->Authentication->getIdentity();
        
        // Si no está logueado
        if ($identity === null) {
            $this->Flash->error(__('Debes iniciar sesión para acceder.'));
            return $this->redirect(['controller' => 'Usuarios', 'action' => 'login']);
        }

        // Obtenemos el rol (asegúrate de guardar 'rol' al hacer el login)
        $userRole = strtolower((string)$identity->get('rol'));
        $normalizedAllowed = array_map(
            static fn(string $role): string => strtolower(trim($role)),
            $allowedRoles
        );

        // Si no está en la lista de permitidos
        if (!in_array($userRole, $normalizedAllowed, true)) {
            $this->Flash->error(__('No tienes permisos para acceder a esta sección.'));
            $targetRoute = $fallbackRoute ?? ['controller' => 'Pages', 'action' => 'display', 0 => 'home'];
            
            // Lo mandamos a su propio panel (o al inicio si no tiene uno)
            return $this->redirect($targetRoute);
        }

        return null;
    }

    /**
     * Devuelve la ruta destino según el rol del usuario.
     *
     * @param string $role Nombre del rol (ej. 'admin', 'medico', 'recepcionista', 'paciente').
     * @return array<string, mixed>
     */
    protected function redirectByRole(string $role): array
    {
        return match ($role) {
            'admin'         => ['controller' => 'Administracion', 'action' => 'index'],
            'medico'        => ['controller' => 'Medico', 'action' => 'index'],
            'recepcionista' => ['controller' => 'Recepcionista', 'action' => 'index'],
            'paciente'      => ['controller' => 'Paciente', 'action' => 'index'],
            default         => ['controller' => 'Pages', 'action' => 'display', 'home'],
        };
    }

}
