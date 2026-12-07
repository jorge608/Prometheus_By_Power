<?php 
declare(strict_types=1);

namespace App\Controller;

class AdministracionController extends AppController
{


    public function beforeFilter(\Cake\Event\EventInterface $event): void{
        
        parent::beforeFilter($event);

        // Permite el acceso a esta página sin requerir login
        //$this->Authentication->allowUnauthenticated(['index']);
    }

    public function initialize(): void
    {
        parent::initialize();
        // Usa el nombre exacto de tu archivo en templates/layout/ (sin .php)
        $this->viewBuilder()->setLayout('admin');
    }
    public function index()
    {
        // Aquí puedes agregar la lógica para la página de administración
        $dashboardConfig = [
            'areaLabels' => ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
            'areaData'   => [12, 19, 15, 24, 28, 35, 31, 42, 39, 48, 53, 61],
            'barLabels'  => ['Admin', 'Médico', 'Recepción', 'Paciente'],
            'barData'    => [1, 8, 5, 42],
        ];
        
        $this->set(compact('dashboardConfig'));
    }
}

?>