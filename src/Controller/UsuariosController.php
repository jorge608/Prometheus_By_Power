<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\I18n\DateTime;
use Cake\Datasource\Exception\RecordNotFoundException;

/**
 * Usuarios Controller
 *
 * @property \App\Model\Table\UsuariosTable $Usuarios
 */
class UsuariosController extends AppController
{
    /**
     * Máximo de intentos fallidos antes de bloquear la cuenta.
     */
    private const MAX_INTENTOS = 5;

    /**
     * Roles que requieren llave única para login/registro.
     */
    private const ROLES_CON_LLAVE = ['medico', 'recepcionista'];

    /**
     * Roles registrables públicamente.
     */
    private const ROLES_REGISTRABLES = ['medico', 'recepcionista', 'paciente'];

    /**
     * Acciones que requieren rol admin.
     */
    private const ACCIONES_ADMIN = ['index', 'add', 'edit', 'delete'];

    /**
     * beforeFilter: marca login y register como acciones que NO requieren
     * autenticación. Esto evita el bucle infinito de redirecciones
     * (ERR_TOO_MANY_REDIRECTS) cuando el middleware redirige a /usuarios/login
     * y esa misma acción vuelve a exigir autenticación.
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $this->Authentication->addUnauthenticatedActions(['login', 'register']);
    }

    /**
     * Expone el usuario logueado a todas las vistas.
     */
    public function beforeRender(EventInterface $event): void
    {
        parent::beforeRender($event);

        $identity = $this->Authentication->getIdentity();
        $this->set('currentUser', $identity);
    }

    /**
     * Autorización básica por rol para acciones administrativas.
     * Devuelve null si está permitido, o un Response de redirección si no.
     */
    private function requireAdmin(): ?\Cake\Http\Response
    {
        $identity = $this->Authentication->getIdentity();
        if ($identity === null) {
            $this->Flash->error(__('Debes iniciar sesión.'));

            return $this->redirect(['action' => 'login']);
        }

        $rol = strtolower((string)($identity->get('rol') ?? ''));
        if ($rol !== 'admin') {
            $this->Flash->error(__('No tienes permisos para esta acción.'));

            return $this->redirect($this->routeByRole($rol));
        }

        return null;
    }

    /**
     * Determina la ruta destino según el rol del usuario.
     *
     * @return array<string, mixed>
     */
    private function routeByRole(string $nombreRol): array
    {
        return match (strtolower(trim($nombreRol))) {
            'admin'          => ['controller' => 'Administracion', 'action' => 'index'],
            'medico'         => ['controller' => 'Cita', 'action' => 'index'],
            'recepcionista'  => ['controller' => 'Paciente', 'action' => 'index'],
            'paciente'       => ['controller' => 'Cita', 'action' => 'index'],
            default          => ['controller' => 'Pages', 'action' => 'display', 0 => 'home'],
        };
    }

    /**
     * Lista los roles como [id_rol => nombre_rol].
     *
     * @param array<string>|null $soloNombres
     * @return array<int, string>
     */
    private function listarRoles(?array $soloNombres = null): array
    {
        $query = $this->Usuarios->Roles->find('list', [
            'keyField'   => 'id_rol',
            'valueField' => 'nombre_rol',
        ]);

        if ($soloNombres !== null) {
            $query->where(['LOWER(nombre_rol) IN' => $soloNombres]);
        }

        return $query->toArray();
    }

    /**
     * Escribe la identidad mínima en sesión tras un login/registro exitoso.
     * Compatible con el formato que espera el plugin Authentication.
     */
    private function persistirIdentidad(array $data): void
    {
        $this->request->getSession()->renew();
        $this->request->getSession()->write('Auth', $data);
    }

    // ------------------------------------------------------------------
    // CRUD
    // ------------------------------------------------------------------

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $query = $this->Usuarios->find()->contain(['Roles']);
        $usuarios = $this->paginate($query);

        $this->set(compact('usuarios'));
    }

    /**
     * View method
     *
     * @param string|null $id Usuario id.
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function view($id = null)
    {
        $identity = $this->Authentication->getIdentity();
        if ($identity === null) {
            $this->Flash->error(__('Debes iniciar sesión.'));

            return $this->redirect(['action' => 'login']);
        }

        $rol = strtolower((string)($identity->get('rol') ?? ''));

        // Admin ve cualquiera; cada usuario solo se ve a sí mismo.
        if ($rol !== 'admin' && (int)$id !== (int)$identity->get('id_usuario')) {
            $this->Flash->error(__('No tienes permisos para ver este usuario.'));

            return $this->redirect($this->routeByRole($rol));
        }

        try {
            $usuario = $this->Usuarios->get($id, contain: ['Roles']);
        } catch (RecordNotFoundException $e) {
            $this->Flash->error(__('El usuario no existe.'));

            return $this->redirect(['action' => 'index']);
        }

        $this->set(compact('usuario'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $usuario = $this->Usuarios->newEmptyEntity();
        $roles = $this->listarRoles();

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            // Validación mínima explícita
            if (empty($data['usuario']) || empty($data['email']) || empty($data['password'])) {
                $this->Flash->error(__('Usuario, email y contraseña son obligatorios.'));
            } else {
                // Hash explícito
                $data['password'] = password_hash((string)$data['password'], PASSWORD_DEFAULT);
                $data['activo'] = true;

                $usuario = $this->Usuarios->patchEntity($usuario, $data);
                if ($this->Usuarios->save($usuario)) {
                    $this->Flash->success(__('El usuario se guardó correctamente.'));

                    return $this->redirect(['action' => 'index']);
                }
                $this->Flash->error(__('No se pudo guardar el usuario. Revisa los campos.'));
            }
        }

        $this->set(compact('usuario', 'roles'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Usuario id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     */
    public function edit($id = null)
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        try {
            $usuario = $this->Usuarios->get($id, contain: ['Roles']);
        } catch (RecordNotFoundException $e) {
            $this->Flash->error(__('El usuario no existe.'));

            return $this->redirect(['action' => 'index']);
        }

        $roles = $this->listarRoles();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

            // Si se envía contraseña, se hashea; si no, se conserva la actual.
            if (!empty($data['password'])) {
                $data['password'] = password_hash((string)$data['password'], PASSWORD_DEFAULT);
            } else {
                unset($data['password']);
            }

            $usuario = $this->Usuarios->patchEntity($usuario, $data, ['validate' => 'default']);
            if ($this->Usuarios->save($usuario)) {
                $this->Flash->success(__('El usuario se guardó correctamente.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar el usuario. Revisa los campos.'));
        }

        $this->set(compact('usuario', 'roles'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Usuario id.
     * @return \Cake\Http\Response|null Redirects to index.
     */
    public function delete($id = null)
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $this->request->allowMethod(['post', 'delete']);

        try {
            $usuario = $this->Usuarios->get($id);
        } catch (RecordNotFoundException $e) {
            $this->Flash->error(__('El usuario no existe.'));

            return $this->redirect(['action' => 'index']);
        }

        if ($this->Usuarios->delete($usuario)) {
            $this->Flash->success(__('El usuario se eliminó correctamente.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar el usuario.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    // ------------------------------------------------------------------
    // Autenticación
    // ------------------------------------------------------------------

    /**
     * Login con validación manual (usuario/email + password + rol + llave).
     */
    public function login()
    {
        $this->request->allowMethod(['get', 'post']);

        // Si ya hay sesión, redirigir al home del rol.
        $identity = $this->Authentication->getIdentity();
        if ($identity !== null) {
            return $this->redirect($this->routeByRole((string)$identity->get('rol')));
        }

        $roles = $this->listarRoles();

        if ($this->request->is('post')) {
            $identificador = trim((string)$this->request->getData('identificador'));
            $password      = (string)$this->request->getData('password');
            $idrol         = (int)$this->request->getData('idrol');
            $llaveUnica    = trim((string)$this->request->getData('llave_unica'));

            $nombreRol     = strtolower((string)($roles[$idrol] ?? ''));
            $requiereLlave = in_array($nombreRol, self::ROLES_CON_LLAVE, true);

            if ($identificador === '' || $password === '' || $idrol <= 0) {
                $this->Flash->error(__('Completa el rol, usuario/correo y contraseña.'));
                $this->set(compact('roles'));

                return null;
            }

            if ($requiereLlave && $llaveUnica === '') {
                $this->Flash->error(__('La llave única es obligatoria para Médico y Recepcionista.'));
                $this->set(compact('roles'));

                return null;
            }

            $usuario = $this->Usuarios->find()
                ->contain(['Roles'])
                ->where([
                    'Usuarios.idrol'   => $idrol,
                    'Usuarios.activo'  => true,
                    'OR' => [
                        'Usuarios.usuario' => $identificador,
                        'Usuarios.email'   => $identificador,
                    ],
                ])
                ->first();

            if ($usuario === null) {
                // No revelamos si el usuario existe o no.
                $this->Flash->error(__('Credenciales, rol o llave única no válidos.'));
                $this->set(compact('roles'));

                return null;
            }

            // Verificar contraseña
            if (!password_verify($password, (string)$usuario->password)) {
                $this->registrarIntentoFallido($usuario);
                $this->Flash->error(__('Credenciales, rol o llave única no válidos.'));
                $this->set(compact('roles'));

                return null;
            }

            // Verificar llave única contra llaves_acceso (fuente de verdad)
            if ($requiereLlave) {
                $llaveValida = $this->fetchTable('LlavesAcceso')->find()
                    ->where([
                        'llave'      => $llaveUnica,
                        'idrol'      => $idrol,
                        'usada'      => true,
                        'id_usuario' => $usuario->id_usuario, // la llave debe haber sido usada por este usuario
                    ])
                    ->first();

                if ($llaveValida === null) {
                    $this->registrarIntentoFallido($usuario);
                    $this->Flash->error(__('La llave única no es válida para este usuario.'));
                    $this->set(compact('roles'));

                    return null;
                }
            }

            // Login exitoso
            $usuario->ultimo_acceso       = new DateTime();
            $usuario->intentos_fallidos   = 0;
            $this->Usuarios->save($usuario, ['checkRules' => false]);

            $rolReal = (string)($usuario->rol->nombre_rol ?? $nombreRol);

            $this->persistirIdentidad([
                'id_usuario' => $usuario->id_usuario,
                'usuario'    => $usuario->usuario,
                'email'      => $usuario->email,
                'idrol'      => $usuario->idrol,
                'rol'        => $rolReal,
            ]);

            $this->Flash->success(__('Sesión iniciada como {0}.', $rolReal));

            return $this->redirect($this->routeByRole($rolReal));
        }

        $this->set(compact('roles'));

        return null;
    }

    /**
     * Incrementa intentos_fallidos y bloquea la cuenta al superar el umbral.
     */
    private function registrarIntentoFallido(\App\Model\Entity\Usuario $usuario): void
    {
        $usuario->intentos_fallidos = (int)$usuario->intentos_fallidos + 1;

        if ($usuario->intentos_fallidos >= self::MAX_INTENTOS) {
            $usuario->activo = false;
            $this->Flash->error(__('Cuenta bloqueada por demasiados intentos fallidos. Contacta al administrador.'));
        }

        $this->Usuarios->save($usuario, ['checkRules' => false]);
    }

    /**
     * Registro público. Solo medico, recepcionista y paciente.
     * La llave única se valida contra llaves_acceso (el trigger de PG impide
     * que existan llaves para otros roles).
     */
    public function register()
    {
        $this->request->allowMethod(['get', 'post']);

        $roles = $this->listarRoles(self::ROLES_REGISTRABLES);
        $usuario = $this->Usuarios->newEmptyEntity();

        if ($this->request->is('post')) {
            $datos = $this->request->getData();
            $idrol = (int)($datos['idrol'] ?? 0);
            $nombreRol = strtolower((string)($roles[$idrol] ?? ''));

            if (!in_array($nombreRol, self::ROLES_REGISTRABLES, true)) {
                $this->Flash->error(__('Selecciona un rol válido.'));
                $this->set(compact('usuario', 'roles'));

                return null;
            }

            // Validación explícita de campos obligatorios
            $faltantes = [];
            foreach (['usuario', 'email', 'password'] as $campo) {
                if (trim((string)($datos[$campo] ?? '')) === '') {
                    $faltantes[] = $campo;
                }
            }
            if ($faltantes !== []) {
                $this->Flash->error(__('Faltan campos obligatorios: {0}.', implode(', ', $faltantes)));
                $this->set(compact('usuario', 'roles'));

                return null;
            }

            $llavesTable   = $this->fetchTable('LlavesAcceso');
            $llaveRegistro = null;
            $requiereLlave = in_array($nombreRol, self::ROLES_CON_LLAVE, true);
            $llaveGenerada = null;

            if ($requiereLlave) {
                $prefijo= strtoupper(substr($nombreRol, 0, 3)); 
                $llaveGenerada = $prefijo . '-' . strtoupper(bin2hex(random_bytes(4)));
                // Creamos la entidad de la llave
                $llaveRegistro = $llavesTable->newEmptyEntity();
                $llaveRegistro->llave = $llaveGenerada;
                $llaveRegistro->idrol = $idrol;
                $llaveRegistro->usada = false;
                

                // Al guardar esto, el trigger de PostgreSQL validará que el idrol sea médico o recepcionista.
                if (!$llavesTable->save($llaveRegistro)) {
                    $this->Flash->error(__('No se pudo generar la llave única. Intenta de nuevo.'));
                    $this->set(compact('usuario', 'roles'));

                    return null;
                }
            }

            // Hash explícito + activo
            $datos['password'] = password_hash((string)$datos['password'], PASSWORD_DEFAULT);
            $datos['activo']   = true;

            $usuario = $this->Usuarios->patchEntity($usuario, $datos);

            $guardado = $this->Usuarios->getConnection()->transactional(
                function () use ($usuario, $llaveRegistro, $llavesTable) {
                    if (!$this->Usuarios->save($usuario)) {
                        return false;
                    }

                    if ($llaveRegistro !== null) {
                        $llaveRegistro->usada      = true;
                        $llaveRegistro->usada_en   = new DateTime();
                        $llaveRegistro->id_usuario = $usuario->id_usuario; // trazabilidad
                        if (!$llavesTable->save($llaveRegistro)) {
                            return false;
                        }
                    }

                    return true;
                }
            );

            if ($guardado) {
                $this->persistirIdentidad([
                    'id_usuario' => $usuario->id_usuario,
                    'usuario'    => $usuario->usuario,
                    'email'      => $usuario->email,
                    'idrol'      => $usuario->idrol,
                    'rol'        => $nombreRol,
                ]);

                if($llaveGenerada){
                    $this->Flash->set($llaveGenerada, ['key' => 'llave_generada']);
                    $this->Flash->success(__('Cuenta creada correctamente. Tu llave de acceso única es: ') . '<strong>' . $llaveGenerada . '</strong>', ['escape' => false]);
                } else {
                    $this->Flash->success(__('Cuenta creada correctamente.'));
                }
                return $this->redirect($this->routeByRole($nombreRol));
            }

            // Si falló, eliminamos la llave que habíamos generado para no dejar basura
            if($llaveRegistro !== null && $llaveRegistro->id_llave){
                $llavesTable->delete($llaveRegistro);
            }

            $this->Flash->error(__('No se pudo registrar el usuario. Revisa los campos.'));
        }

        $this->set(compact('usuario', 'roles'));

        return null;
    }

    /**
     * Logout (solo POST para evitar CSRF logout por GET).
     */
    public function logout()
    {
        $this->request->allowMethod(['post']);

        // Destruir la identidad del plugin Authentication
        if ($this->components()->has('Authentication')) {
            $this->Authentication->logout();
        }

        $this->request->getSession()->delete('Auth');
        $this->request->getSession()->destroy();
        $this->Flash->success(__('Has cerrado sesión.'));

        return $this->redirect(['action' => 'login']);
    }
}