<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\Event\EventInterface;
use Cake\Http\Response;
use Cake\I18n\DateTime;
use LogicException;

/**
 * Usuarios Controller
 *
 * @property \App\Model\Table\UsuariosTable $Usuarios
 * @property \Authentication\Controller\Component\AuthenticationComponent $Authentication
 */
class UsuariosController extends AppController
{
    private const MAX_INTENTOS = 5;
    private const ROLES_CON_LLAVE = ['medico', 'recepcionista'];
    private const ROLES_REGISTRABLES = ['medico', 'recepcionista', 'paciente'];

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        // Acciones públicas (no requieren estar logueado)
        $this->Authentication->addUnauthenticatedActions(['login', 'register']);

        // Proteger acciones administrativas
        $action = $this->request->getParam('action');
        if (in_array($action, ['index', 'view', 'add', 'edit', 'delete'], true)) {
            $redirect = $this->checkRole(['admin']);
            if ($redirect) {
                $this->response = $redirect;
                $event->stopPropagation();
                return;
            }
        }
    }

    public function beforeRender(EventInterface $event): void
    {
        parent::beforeRender($event);
        $this->set('currentUser', $this->Authentication->getIdentity());
    }

    public function index()
    {
        $query = $this->Usuarios->find()->contain(['Roles']);
        $usuarios = $this->paginate($query);
        $this->set(compact('usuarios'));
    }

    /**
     * Create an account with a securely hashed password.
     *
     * @return Response|null
     */
    public function add(): ?Response
    {
        $usuario = $this->Usuarios->newEmptyEntity();
        $roles = $this->listarRoles();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $password = (string)($data['password'] ?? '');
            if ($password === '') {
                $this->Flash->error(__('La contraseña es obligatoria.'));
                $this->set(compact('usuario', 'roles'));

                return null;
            }

            $roleId = filter_var($data['idrol'] ?? null, FILTER_VALIDATE_INT);
            if ($roleId === false || !isset($roles[$roleId])) {
                $this->Flash->error(__('Selecciona un rol válido.'));
                $this->set(compact('usuario', 'roles'));

                return null;
            }

            $nombreRol = strtolower(trim((string)($roles[$roleId] ?? '')));
            $requiereLlave = in_array($nombreRol, self::ROLES_CON_LLAVE, true);
            $llavesTable = $this->fetchTable('LlavesAcceso');
            $llaveRegistro = null;
            $llaveGenerada = null;

            //Generacion automática de la llave si el rol requiere una
            if($requiereLlave) {
                $prefijo = strtoupper(substr($nombreRol, 0, 3));
                $llaveGenerada = $prefijo . '-' . strtoupper(bin2hex(random_bytes(4)));

                $llaveRegistro = $llavesTable->newEmptyEntity();
                $llaveRegistro->llave = $llaveGenerada;
                $llaveRegistro->idrol = $roleId;
                $llaveRegistro->usada = false;
                $llaveRegistro->creada_en = new DateTime();
                $llaveRegistro->usada_en = new DateTime();

                if (!$llavesTable->save($llaveRegistro)) {
                    $this->Flash->error(__('Error al generar la llave de acceso. Contacta al administrador.'));
                    $this->set(compact('usuario', 'roles'));
                    return null;
                }
            }   

            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
            $data['idrol'] = $roleId;
            $data['activo'] = filter_var($data['activo'] ?? true, FILTER_VALIDATE_BOOLEAN);
            $usuario = $this->Usuarios->patchEntity($usuario, $data, [
                'fields' => ['usuario', 'email', 'password', 'idrol', 'activo'],
            ]);
            $usuario->creado_en = new DateTime();
            $usuario->intentos_fallidos = 0;

           //Se guarda el usuario y se vincula la llave
           $guardado = $this->Usuarios->getConnection()->transactional(
                function () use ($usuario, $llaveRegistro, $llavesTable) {
                    if (!$this->Usuarios->save($usuario)) {
                        return false;
                    }

                    if ($llaveRegistro !== null ) {
                        $llaveRegistro->id_usuario = $usuario->id_usuario;
                        if (!$llavesTable->save($llaveRegistro)) {
                            return false;
                        }
                    }
                    return true;
                }
            );

            if ($guardado) {
                if($llaveGenerada !== null) {
                    $this->request->getSession()->write('llaveGenerada', $llaveGenerada);
                    $this->Flash->success(
                        __('Cuenta creada. Tu llave de acceso generada automáticamente es: <strong>{0}</strong>', $llaveGenerada),
                        ['escape' => false]
                    );
                } else {
                    $this->Flash->success(__('La cuenta se creó correctamente.'));
                }
                return $this->redirect(['action' => 'index']);
            }

            // Si falla la transacción, borramos la llave
            if ($llaveRegistro !== null && $llaveRegistro->id_llave) {
                $llavesTable->delete($llaveRegistro);
            }

            $this->Flash->error(__('No se pudo crear la cuenta. Revisa los datos ingresados.'));

        }

        $this->set(compact('usuario', 'roles'));

        return null;
    }

    /**
     * Show an account and its role.
     *
     * @param string|null $id Usuario id.
     * @return Response|null
     */
    public function view(?string $id = null): ?Response
    {
        try {
            $usuario = $this->Usuarios->get($id, contain: ['Roles']);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('El usuario no existe.'));

            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('usuario'));

        return null;
    }

    /**
     * Update an account without exposing or replacing its password implicitly.
     *
     * @param string|null $id Usuario id.
     * @return Response|null
     */
    public function edit(?string $id = null): ?Response
    {
        $usuario = $this->Usuarios->get($id);
        $roles = $this->listarRoles();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $identity = $this->Authentication->getIdentity();
            if ($identity === null) {
                throw new LogicException('An authenticated administrator is required to edit user accounts.');
            }

            $roleId = filter_var($data['idrol'] ?? $usuario->idrol, FILTER_VALIDATE_INT);
            if ($roleId === false || !isset($roles[$roleId])) {
                $this->Flash->error(__('Selecciona un rol válido.'));
                $this->set(compact('usuario', 'roles'));

                return null;
            }

            $data['idrol'] = $roleId;
            $isEditingSelf = (int)$usuario->id_usuario === (int)$identity['id_usuario'];
            $isActive = isset($data['activo'])
                ? filter_var($data['activo'], FILTER_VALIDATE_BOOLEAN)
                : (bool)$usuario->activo;

            if (
                $isEditingSelf &&
                (
                    (int)($data['idrol'] ?? 0) !== (int)$usuario->idrol ||
                    !$isActive
                )
            ) {
                $this->Flash->error(__('No puedes cambiar tu propio rol ni desactivar tu cuenta.'));
                $this->set(compact('usuario', 'roles'));

                return null;
            }

            $fields = ['usuario', 'email', 'idrol', 'activo'];
            $password = (string)($data['password'] ?? '');
            if ($password !== '') {
                $data['password'] = password_hash($password, PASSWORD_DEFAULT);
                $fields[] = 'password';
            } else {
                unset($data['password']);
            }
            $data['activo'] = $isActive;

            $usuario = $this->Usuarios->patchEntity($usuario, $data, ['fields' => $fields]);
            if ($this->Usuarios->save($usuario)) {
                $this->Flash->success(__('La cuenta se actualizó correctamente.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo actualizar la cuenta. Revisa los datos ingresados.'));
        }

        $this->set(compact('usuario', 'roles'));

        return null;
    }

    /**
     * Delete an account while preserving the last active administrator.
     *
     * @param string|null $id Usuario id.
     * @return Response
     */
    public function delete(?string $id = null): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $usuario = $this->Usuarios->get($id);
        $identity = $this->Authentication->getIdentity();
        if ($identity === null) {
            throw new LogicException('An authenticated administrator is required to delete user accounts.');
        }

        if ((int)$usuario->id_usuario === (int)$identity['id_usuario']) {
            $this->Flash->error(__('No puedes eliminar tu propia cuenta.'));

            return $this->redirect(['action' => 'index']);
        }

        $adminRoleId = null;
        foreach ($this->listarRoles() as $roleId => $roleName) {
            if (strtolower($roleName) === 'admin') {
                $adminRoleId = (int)$roleId;
                break;
            }
        }

        if ($adminRoleId !== null && (int)$usuario->idrol === $adminRoleId && $usuario->activo) {
            $otherActiveAdmins = $this->Usuarios->find()
                ->where([
                    'idrol' => $adminRoleId,
                    'activo' => true,
                    'id_usuario !=' => $usuario->id_usuario,
                ])
                ->count();
            if ($otherActiveAdmins === 0) {
                $this->Flash->error(__('No se puede eliminar la última cuenta administradora activa.'));

                return $this->redirect(['action' => 'index']);
            }
        }

        if ($this->Usuarios->delete($usuario)) {
            $this->Flash->success(__('La cuenta se eliminó correctamente.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar la cuenta.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Lógica de Login
     */
    public function login()
    {
        $this->request->allowMethod(['get', 'post']);
        $roles = $this->listarRoles();

        if ($this->request->is('post')) {
            $identificador = trim((string)$this->request->getData('identificador'));
            $password      = (string)$this->request->getData('password');
            $idrol         = (int)$this->request->getData('idrol');
            $llaveUnica    = trim((string)$this->request->getData('llave_unica'));

            $nombreRol     = strtolower(trim((string)($roles[$idrol] ?? '')));
            $requiereLlave = in_array($nombreRol, self::ROLES_CON_LLAVE, true);

            // Validaciones básicas
            if ($identificador === '' || $password === '' || $idrol <= 0) {
                $this->Flash->error(__('Completa el rol, usuario/correo y contraseña.'));
                $this->set(compact('roles'));
                return null;
            }

            if ($requiereLlave && $llaveUnica === '') {
                $this->Flash->error(__('La llave única es obligatoria para el perfil {0}.', $nombreRol));
                $this->set(compact('roles'));
                return null;
            }

            // Buscar usuario (traemos la relación Roles para saber su rol real)
            $usuario = $this->Usuarios->find()
                ->contain(['Roles'])
                ->where([
                    'Usuarios.idrol'   => $idrol,
                    'OR' => [
                        'Usuarios.usuario' => $identificador,
                        'Usuarios.email'   => $identificador,
                    ],
                ])
                ->first();

            // Si la cuenta está inactiva o bloqueada
            if ($usuario !== null && !$usuario->activo) {
                $this->Flash->error(__('Esta cuenta está inactiva o bloqueada. Contacta al administrador.'));
                $this->set(compact('roles'));
                return null;
            }

            // Verificar contraseña
            if ($usuario !== null && password_verify($password, (string)$usuario->password)) {
                $llaveEntity = null;
                // Validar llave si es médico o recepcionista
                if ($requiereLlave) {
                    $llavesTable = $this->fetchTable('LlavesAcceso');
                    $llaveEntity = $llavesTable->find()
                        ->where([
                            'llave'      => $llaveUnica,
                            'idrol'      => $idrol,
                        ])->first();
                    
                    // Si la llave no existe o ya pertenece a otro usuario, lo rebotamos
                    $perteneceAOtroUsuario = $llaveEntity !== null
                        && $llaveEntity->id_usuario !== null
                        && (int)$llaveEntity->id_usuario !== (int)$usuario->id_usuario;

                    if ($llaveEntity === null || $perteneceAOtroUsuario) {
                        $this->registrarIntentoFallido($usuario);
                        $this->Flash->error(__('La llave única no es válida.'));
                        $this->set(compact('roles'));
                        return null;
                    }

                    // Si es su primera vez, la vinculamos y la marcamos como usada
                    if ($llaveEntity->id_usuario === null) {
                        $llaveEntity->id_usuario = $usuario->id_usuario;
                    }
                    if (!$llaveEntity->usada) {
                        $llaveEntity->usada = true;
                        $llaveEntity->usada_en = new DateTime();
                    }
                    
                    $llavesTable->save($llaveEntity);
                }

                // Login Exitoso
                $usuario->ultimo_acceso = new DateTime();
                $usuario->intentos_fallidos = 0;
                $this->Usuarios->save($usuario, ['checkRules' => false]);

                // Asignar 'rol' explícitamente a la entidad antes de setIdentity
                $rolEfectivo = strtolower(trim((string)($usuario->role->nombre_rol ?? $nombreRol)));
                $usuario->set('rol', $rolEfectivo);

                $this->Authentication->setIdentity($usuario);
                $this->Flash->success(__('Sesión iniciada como {0}.', $rolEfectivo));

                return $this->redirect($this->redirectByRole($rolEfectivo));
            }

            $this->Flash->error(__('Credenciales, rol o llave única no válidos.'));
            if ($usuario !== null) {
                $this->registrarIntentoFallido($usuario);
            }
        }

        $this->set(compact('roles'));
        return null;
    }

    /**
     * Registro de Usuarios (Genera llave automática para Médicos/Recepción)
     */
    public function register()
    {
        $this->request->allowMethod(['get', 'post']);
        $roles = $this->listarRoles(self::ROLES_REGISTRABLES);
        $usuario = $this->Usuarios->newEmptyEntity();

        if ($this->request->is('post')) {
            $datos = $this->request->getData();
            $idrol = (int)($datos['idrol'] ?? 0);
            $nombreRol = strtolower(trim((string)($roles[$idrol] ?? '')));

            // Validar que el rol sea permitido
            if (!in_array($nombreRol, self::ROLES_REGISTRABLES, true)) {
                $this->Flash->error(__('Selecciona un rol válido.'));
                $this->set(compact('usuario', 'roles'));
                return null;
            }

            // Validar campos obligatorios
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

            // Preparar variables para la llave
            $llavesTable = $this->fetchTable('LlavesAcceso');
            $requiereLlave = in_array($nombreRol, self::ROLES_CON_LLAVE, true);
            $llaveRegistro = null;
            $llaveGenerada = null;

            // GENERACIÓN AUTOMÁTICA DE LA LLAVE
            if ($requiereLlave) {
                $prefijo = strtoupper(substr($nombreRol, 0, 3));
                $llaveGenerada = $prefijo . '-' . strtoupper(bin2hex(random_bytes(4)));

                $llaveRegistro = $llavesTable->newEmptyEntity();
                $llaveRegistro->llave = $llaveGenerada;
                $llaveRegistro->idrol = $idrol;
                $llaveRegistro->usada = false;
                $llaveRegistro->creada_en = new DateTime();
                
                if (!$llavesTable->save($llaveRegistro)) {
                    $this->Flash->error(__('Error al generar la llave de acceso. Contacta al administrador.'));
                    $this->set(compact('usuario', 'roles'));
                    return null;
                }
            }

            // Preparar contraseña
            $datos['password'] = password_hash((string)$datos['password'], PASSWORD_DEFAULT);
            $datos['activo'] = true;
            $usuario = $this->Usuarios->patchEntity($usuario, $datos);

            // Guardar Usuario y actualizar Llave en una Transacción
            $guardado = $this->Usuarios->getConnection()->transactional(
                function () use ($usuario, $llaveRegistro, $llavesTable) {
                    if (!$this->Usuarios->save($usuario)) {
                        return false;
                    }

                    if ($llaveRegistro !== null) {
                        $llaveRegistro->id_usuario = $usuario->id_usuario;
                        if (!$llavesTable->save($llaveRegistro)) {
                            return false;
                        }
                    }
                    return true;
                }
            );

            // Si todo salió bien, iniciar sesión
            if ($guardado) {
                $usuario->set('rol', $nombreRol);
                $this->Authentication->setIdentity($usuario);
                
                if ($llaveGenerada !== null) {
                    $this->request->getSession()->write('llaveGenerada', $llaveGenerada);
                    $this->Flash->success(
                        __('Cuenta creada. Tu llave de acceso generada automáticamente es: <strong>{0}</strong>', $llaveGenerada),
                        ['escape' => false]
                    );
                } else {
                    $this->Flash->success(__('Cuenta creada correctamente.'));
                }

                return $this->redirect($this->redirectByRole($nombreRol));
            }

            // Si falla la transacción, borramos la llave
            if ($llaveRegistro !== null && $llaveRegistro->id_llave) {
                $llavesTable->delete($llaveRegistro);
            }

            $this->Flash->error(__('No se pudo registrar el usuario. Revisa los campos.'));
        }

        $this->set(compact('usuario', 'roles'));
        return null;
    }

    public function logout()
    {
        $this->request->allowMethod(['post']);
        $this->Authentication->logout();
        $this->Flash->success(__('Has cerrado sesión.'));
        return $this->redirect(['action' => 'login']);
    }

    // --- Métodos Auxiliares ---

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

    private function registrarIntentoFallido(\App\Model\Entity\Usuario $usuario): void
    {
        $usuario->intentos_fallidos = (int)$usuario->intentos_fallidos + 1;
        if ($usuario->intentos_fallidos >= self::MAX_INTENTOS) {
            $usuario->activo = false;
            $this->Flash->error(__('Cuenta bloqueada por demasiados intentos.'));
        }
        $this->Usuarios->save($usuario, ['checkRules' => false]);
    }
}